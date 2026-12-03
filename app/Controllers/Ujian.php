<?php

namespace App\Controllers;

use App\Libraries\ExamSecurity;

/**
 * Alur ujian teori siswa.
 *
 * Keamanan:
 * - masuk lewat token acak per siswa (bukan md5 NISN)
 * - identitas siswa diambil dari session server, bukan dari input POST
 * - deadline & penguncian ditegakkan di server
 * - skor tidak pernah dikirim per jawaban (tidak ada oracle kunci jawaban)
 * - pelanggaran dicatat di server (ujian_log)
 */
class Ujian extends BaseController
{
    /** @var ExamSecurity */
    protected $exam;

    public function __construct()
    {
        $this->exam = new ExamSecurity();
    }

    // ------------------------------------------------------------------
    // Masuk ujian
    // ------------------------------------------------------------------

    public function mulai($token = null)
    {
        if (!$this->exam->ready()) {
            return $this->halamanInfo(
                'Ujian Belum Siap',
                'Skema keamanan ujian belum terpasang di server. Hubungi panitia UKK.'
            );
        }

        $siswa = $this->exam->siswaByToken((string) $token);
        if (!$siswa) {
            return $this->halamanInfo('Akses Tidak Sah', 'Token ujian tidak valid. Minta panitia mencetak ulang kartu peserta Anda.', 403);
        }

        return $this->jalankanUjian($siswa);
    }

    /**
     * Token lama (md5 NISN) — hanya berlaku kalau admin menyalakan
     * "izinkan token lama" pada event. Default mati.
     */
    public function mulai_legacy($id_siswa = null, $token = null)
    {
        if (!$this->exam->ready()) {
            return $this->halamanInfo(
                'Ujian Belum Siap',
                'Skema keamanan ujian belum terpasang di server. Hubungi panitia UKK.'
            );
        }

        $db    = \Config\Database::connect();
        $siswa = $db->table('siswa')->where('id_siswa', (int) $id_siswa)->get()->getRowArray();

        if (!$siswa || !hash_equals(md5((string) $siswa['nisn']), (string) $token)) {
            return $this->halamanInfo('Akses Tidak Sah', 'Token ujian tidak valid.', 403);
        }

        $id_event = $this->exam->eventIdForSiswa((int) $siswa['id_siswa']);
        $settings = $this->exam->eventSettings((int) $id_event);

        if ($settings['izin_token_lama'] !== 1) {
            return $this->halamanInfo(
                'Kartu Peserta Lama Tidak Berlaku',
                'Kartu dengan token lama sudah tidak dipakai. Minta panitia UKK mencetak ulang kartu peserta (QR baru).',
                403
            );
        }

        return $this->jalankanUjian($siswa);
    }

    protected function jalankanUjian(array $siswa)
    {
        $id_siswa = (int) $siswa['id_siswa'];
        $id_event = $this->exam->eventIdForSiswa($id_siswa);

        if (!$id_event) {
            return $this->halamanInfo(
                'Belum Dijadwalkan',
                'Anda belum terdaftar pada jadwal UKK mana pun. Hubungi panitia.'
            );
        }

        $this->exam->tokenFor($siswa);

        $hasil = $this->exam->openSession(
            $siswa,
            $id_event,
            $this->request->getIPAddress(),
            (string) $this->request->getUserAgent()
        );

        if ($hasil['state'] === 'selesai') {
            return view('ujian/status_selesai', [
                'nilai'      => $hasil['nilai'] ?? $this->exam->score($id_siswa, $id_event),
                'nama_siswa' => $siswa['nama_siswa'],
                'token'      => $this->exam->tokenFor($siswa),
            ]);
        }

        $db   = \Config\Database::connect();
        $sesi = $hasil['sesi'];
        $soal = $this->soalUntukSesi($sesi, $id_event);
        if (!is_array($soal)) {
            return $soal; // halaman info "soal belum tersedia"
        }

        $jawaban = [];
        foreach ($db->table('jawaban_siswa')->where('id_siswa', $id_siswa)->get()->getResultArray() as $j) {
            $jawaban[(int) $j['id_soal']] = $j['jawaban_pilihan'];
        }

        return view('ujian/halaman_siswa', [
            'siswa'       => $siswa,
            'soal'        => $soal,
            'jawaban'     => $jawaban,
            'sesi'        => $sesi,
            'settings'    => $hasil['settings'],
            'nonce'       => $this->nonce(),
            'token'       => $this->exam->tokenFor($siswa),
            'deadline'    => strtotime($sesi['deadline_at']) * 1000, // JS pakai milidetik
            'pelanggaran' => (int) $sesi['pelanggaran'],
        ]);
    }

    /**
     * Urutan soal dikunci per sesi di session, jadi refresh tidak mengacak ulang.
     */
    protected function soalUntukSesi(array $sesi, int $id_event)
    {
        $db     = \Config\Database::connect();
        $jumlah = (int) $db->table('soal_teori')->where('id_event', $id_event)->countAllResults();

        if ($jumlah === 0) {
            return $this->halamanInfo(
                'Soal Belum Tersedia',
                'Belum ada soal teori untuk event ini. Hubungi panitia UKK.'
            );
        }

        $kunci = 'urutan_soal_' . (int) $sesi['id_sesi'];
        $ids   = session()->get($kunci);

        if (!is_array($ids) || count($ids) !== $jumlah) {
            $rows = $db->table('soal_teori')
                ->select('id_soal')
                ->where('id_event', $id_event)
                ->get()->getResultArray();
            $ids = array_map(static fn ($r) => (int) $r['id_soal'], $rows);
            shuffle($ids);
            session()->set($kunci, $ids);
        }

        $rows = $db->table('soal_teori')->whereIn('id_soal', $ids)->get()->getResultArray();
        $peta = [];
        foreach ($rows as $r) {
            $peta[(int) $r['id_soal']] = $r;
        }

        $urut = [];
        foreach ($ids as $id) {
            if (isset($peta[$id])) {
                $urut[] = $peta[$id];
            }
        }

        return $urut;
    }

    // ------------------------------------------------------------------
    // Simpan jawaban
    // ------------------------------------------------------------------

    public function simpan_ajax()
    {
        $cek = $this->guard();
        if (isset($cek['error'])) {
            return $this->response->setStatusCode(403)->setJSON($cek['error']);
        }

        $sesi     = $cek['sesi'];
        $id_siswa = (int) $sesi['id_siswa'];
        $id_event = (int) $sesi['id_event'];

        $id_soal = (int) $this->request->getPost('id_soal');
        $jawaban = strtoupper(trim((string) $this->request->getPost('jawaban')));

        if (!in_array($jawaban, ['A', 'B', 'C', 'D'], true)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Pilihan jawaban tidak valid.']);
        }

        $db   = \Config\Database::connect();
        $soal = $db->table('soal_teori')->where(['id_soal' => $id_soal, 'id_event' => $id_event])->get()->getRowArray();

        if (!$soal) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Soal bukan milik event ujian ini.']);
        }

        $is_benar = ($jawaban === strtoupper((string) $soal['jawaban_benar'])) ? 1 : 0;

        // Hindari baris ganda tanpa bergantung pada unique index di hosting.
        $db->table('jawaban_siswa')->where(['id_siswa' => $id_siswa, 'id_soal' => $id_soal])->delete();
        $db->table('jawaban_siswa')->insert([
            'id_siswa'        => $id_siswa,
            'id_soal'         => $id_soal,
            'jawaban_pilihan' => $jawaban,
            'is_benar'        => $is_benar,
        ]);

        // Sengaja tanpa skor: mencegah siswa menyimpulkan kunci jawaban.
        return $this->response->setJSON(['status' => 'saved', 'sisa_waktu' => $this->exam->remaining($sesi)]);
    }

    // ------------------------------------------------------------------
    // Selesai / kunci
    // ------------------------------------------------------------------

    public function selesai()
    {
        $cek = $this->guard();
        if (isset($cek['error'])) {
            return $this->response->setStatusCode(403)->setJSON($cek['error']);
        }

        $sesi  = $this->exam->finish($cek['sesi']);
        $siswa = \Config\Database::connect()->table('siswa')->where('id_siswa', (int) $sesi['id_siswa'])->get()->getRowArray();

        return $this->response->setJSON([
            'status'   => 'closed',
            'nilai'    => $sesi['nilai'] ?? $this->exam->score((int) $sesi['id_siswa'], (int) $sesi['id_event']),
            'redirect' => base_url('ujian/status/' . $this->exam->tokenFor($siswa ?? [])),
        ]);
    }

    /**
     * Lapor pelanggaran (dipanggil via fetch / sendBeacon oleh halaman ujian).
     */
    public function lapor()
    {
        $cek = $this->guard();
        if (isset($cek['error'])) {
            return $this->response->setStatusCode(403)->setJSON($cek['error']);
        }

        $jenis = (string) $this->request->getPost('jenis');
        $boleh = ['pindah_tab', 'keluar_fullscreen', 'blur', 'copy', 'devtools'];

        if (!in_array($jenis, $boleh, true)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Jenis pelanggaran tidak dikenal.']);
        }

        $hasil = $this->exam->logViolation($cek['sesi'], $jenis, (string) $this->request->getPost('keterangan'));

        $siswa = \Config\Database::connect()->table('siswa')->where('id_siswa', (int) $cek['sesi']['id_siswa'])->get()->getRowArray();
        $token = $siswa ? $this->exam->tokenFor($siswa) : null;

        return $this->response->setJSON([
            'status'      => $hasil['locked'] ? 'locked' : 'ok',
            'pelanggaran' => $hasil['pelanggaran'],
            'batas'       => $hasil['batas'],
            'redirect'    => $hasil['locked'] ? base_url('ujian/status/' . $token) : null,
        ]);
    }

    /**
     * Halaman hasil setelah ujian dikunci.
     */
    public function status($token = null)
    {
        if (!$this->exam->ready()) {
            return $this->halamanInfo('Ujian Belum Siap', 'Skema keamanan ujian belum terpasang di server.');
        }

        $siswa = $this->exam->siswaByToken((string) $token);
        if (!$siswa) {
            return $this->halamanInfo('Akses Tidak Sah', 'Token ujian tidak valid.', 403);
        }

        $id_siswa = (int) $siswa['id_siswa'];
        $id_event = $this->exam->eventIdForSiswa($id_siswa);
        $db       = \Config\Database::connect();

        $nilai = 0;
        if ($id_event) {
            $this->exam->finalizeIfExpired($id_siswa, (int) $id_event);

            $row = $db->table('nilai_teori')
                ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event])
                ->get()->getRowArray();
            $nilai = $row ? (float) $row['nilai_angka'] : 0;
        }

        return view('ujian/status_selesai', [
            'nilai'      => $nilai,
            'nama_siswa' => $siswa['nama_siswa'],
            'token'      => $this->exam->tokenFor($siswa),
        ]);
    }

    // ------------------------------------------------------------------
    // Rekap nilai praktek
    // ------------------------------------------------------------------

    public function hasil($token = null)
    {
        if (!$this->exam->ready()) {
            return $this->halamanInfo('Belum Tersedia', 'Skema keamanan belum terpasang di server.');
        }

        $siswa = $this->exam->siswaByToken((string) $token);
        if (!$siswa) {
            return $this->halamanInfo('Akses Ditolak', 'Token keamanan tidak valid.', 403);
        }

        return $this->renderHasilPraktek($siswa);
    }

    /**
     * Token lama (md5 NISN) untuk rekap praktek — hanya kalau event mengizinkan.
     */
    public function hasil_praktek($id_siswa = null, $token = null)
    {
        $db    = \Config\Database::connect();
        $siswa = $db->table('siswa')->where('id_siswa', (int) $id_siswa)->get()->getRowArray();

        if (!$siswa || !hash_equals(md5((string) $siswa['nisn']), (string) $token)) {
            return $this->halamanInfo('Akses Ditolak', 'Token keamanan tidak valid.', 403);
        }

        if ($this->exam->ready()) {
            $id_event = $this->exam->eventIdForSiswa((int) $siswa['id_siswa']);
            if ($this->exam->eventSettings((int) $id_event)['izin_token_lama'] !== 1) {
                return $this->halamanInfo('Token Lama Tidak Berlaku', 'Minta panitia mencetak ulang kartu peserta.', 403);
            }
        }

        return $this->renderHasilPraktek($siswa);
    }

    protected function renderHasilPraktek(array $siswa)
    {
        $db       = \Config\Database::connect();
        $id_siswa = (int) $siswa['id_siswa'];

        $event    = $db->table('events')->where('is_active', 1)->get()->getRowArray();
        $id_event = $event['id_event'] ?? $this->exam->eventIdForSiswa($id_siswa);

        $jadwal_pos = $db->table('penjadwalan j')
            ->select('p.id_pos, p.nama_pos, j.tanggal_ujian')
            ->join('pos_ukk p', 'p.id_pos = j.id_pos')
            ->where(['j.id_siswa' => $id_siswa, 'j.id_event' => $id_event])
            ->orderBy('j.tanggal_ujian', 'ASC')
            ->get()->getResultArray();

        $rekap_pos           = [];
        $butuh_remedi_global = false;

        foreach ($jadwal_pos as $jp) {
            $elemen = $db->table('elemen_penilaian')
                ->where('id_pos', $jp['id_pos'])
                ->orderBy('CAST(nama_elemen AS UNSIGNED)', 'ASC')
                ->get()->getResultArray();

            $elemen_data = [];
            $pos_remedi  = false;

            foreach ($elemen as $index => $el) {
                $nilai_row = $db->table('nilai_praktek')
                    ->where([
                        'id_siswa'  => $id_siswa,
                        'id_elemen' => $el['id_elemen'],
                        'id_event'  => $id_event,
                    ])
                    ->get()->getRowArray();

                $nilai = $nilai_row ? $nilai_row['is_kompeten'] : null;

                if ($nilai == 25 || $nilai === null) {
                    $pos_remedi          = true;
                    $butuh_remedi_global = true;
                }

                $elemen_data[] = [
                    'kode'        => 'E-' . ($index + 1),
                    'nama_elemen' => $el['nama_elemen'],
                    'nilai'       => $nilai,
                ];
            }

            $rekap_pos[] = [
                'nama_pos'      => $jp['nama_pos'],
                'tanggal'       => $jp['tanggal_ujian'],
                'elemen'        => $elemen_data,
                'status_remedi' => $pos_remedi,
            ];
        }

        return view('ujian/hasil_praktek', [
            'rekap_pos'    => $rekap_pos,
            'butuh_remedi' => $butuh_remedi_global,
            'nama_siswa'   => $siswa['nama_siswa'],
        ]);
    }

    // ------------------------------------------------------------------
    // Guard & helper
    // ------------------------------------------------------------------

    /**
     * Validasi permintaan tulis: nonce session + sesi ujian aktif + belum deadline.
     */
    protected function guard(): array
    {
        if (!$this->exam->ready()) {
            return ['error' => ['status' => 'error', 'message' => 'Skema ujian belum siap.']];
        }

        if (!$this->nonceValid()) {
            return ['error' => ['status' => 'error', 'message' => 'Sesi halaman kedaluwarsa. Muat ulang halaman ujian.']];
        }

        $state = $this->exam->currentSession();

        if ($state['state'] === 'none') {
            return ['error' => ['status' => 'error', 'message' => 'Sesi ujian tidak ditemukan. Buka lagi link ujian Anda.']];
        }

        if ($state['state'] === 'digantikan') {
            return ['error' => ['status' => 'error', 'message' => 'Ujian ini sedang dibuka di perangkat lain. Tutup perangkat tersebut lalu muat ulang.']];
        }

        if ($state['state'] === 'selesai') {
            return ['error' => ['status' => 'locked', 'message' => 'Ujian sudah dikunci.']];
        }

        return ['sesi' => $state['sesi']];
    }

    protected function nonce(): string
    {
        $nonce = session()->get('ujian_nonce');
        if (!$nonce) {
            $nonce = bin2hex(random_bytes(16));
            session()->set('ujian_nonce', $nonce);
        }

        return $nonce;
    }

    protected function nonceValid(): bool
    {
        $kirim = (string) $this->request->getPost('nonce');
        $asli  = (string) session()->get('ujian_nonce');

        return $asli !== '' && $kirim !== '' && hash_equals($asli, $kirim);
    }

    protected function halamanInfo(string $judul, string $pesan, int $kode = 200)
    {
        return $this->response->setStatusCode($kode)->setBody(view('ujian/info', [
            'judul' => $judul,
            'pesan' => $pesan,
        ]));
    }
}
