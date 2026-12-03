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
    /**
     * Halaman tersembunyi lebih pendek dari ini tidak mengunci ujian
     * (layar mati, notifikasi, telepon masuk, rotasi layar).
     */
    private const GRACE_DETIK = 15;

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

        // Admin yang memindai kartu peserta tidak ikut mengerjakan soal:
        // yang tampil adalah tombol buka kunci untuk siswa tersebut.
        if ($this->isAdminScan()) {
            return $this->halamanAdminScan($siswa);
        }

        $id_siswa = (int) $siswa['id_siswa'];
        $id_event = (int) $this->exam->eventIdForSiswa($id_siswa);

        // Belum ada sesi aktif → tampilkan gerbang "Mulai Mengerjakan".
        // Waktu ujian baru berjalan setelah peserta menekan tombol itu,
        // jadi membaca aturan tidak memakan waktu pengerjaan.
        if ($id_event > 0 && !$this->adaSesiAktif($id_siswa, $id_event) && !$this->sudahSelesai($id_siswa, $id_event)) {
            return $this->jalankanUjian($siswa, true);
        }

        return $this->jalankanUjian($siswa);
    }

    /**
     * Apakah siswa punya sesi ujian aktif (belum selesai) di event ini?
     */
    protected function adaSesiAktif(int $id_siswa, int $id_event): bool
    {
        try {
            return \Config\Database::connect()->table('ujian_sesi')
                ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event, 'status' => 'aktif'])
                ->countAllResults() > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Apakah nilai sudah dikunci (ujian selesai / dikunci pengawas)?
     */
    protected function sudahSelesai(int $id_siswa, int $id_event): bool
    {
        try {
            $nilai = \Config\Database::connect()->table('nilai_teori')
                ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event])
                ->get()->getRowArray();
        } catch (\Throwable $e) {
            return false;
        }

        return $nilai !== null && (int) $nilai['is_locked'] === 1;
    }

    /**
     * Tombol "Mulai Mengerjakan": baru di sini sesi dibuka dan
     * deadline dihitung. Dipanggil dari halaman gerbang lewat fetch.
     */
    public function mulai_kerja()
    {
        if (!$this->exam->ready()) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Skema ujian belum siap.']);
        }

        if (!$this->nonceValid()) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Sesi halaman kedaluwarsa. Muat ulang halaman ujian.']);
        }

        $siswa = $this->exam->siswaByToken((string) $this->request->getPost('token'));
        if (!$siswa) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Token ujian tidak valid.']);
        }

        $id_event = (int) $this->exam->eventIdForSiswa((int) $siswa['id_siswa']);
        if ($id_event <= 0) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Anda belum terdaftar pada jadwal UKK.']);
        }

        $hasil = $this->exam->openSession(
            $siswa,
            $id_event,
            $this->request->getIPAddress(),
            (string) $this->request->getUserAgent()
        );

        if ($hasil['state'] === 'selesai') {
            return $this->response->setJSON([
                'status'   => 'selesai',
                'redirect' => base_url('ujian/status/' . $this->exam->tokenFor($siswa)),
            ]);
        }

        $sesi = $hasil['sesi'];

        return $this->response->setJSON([
            'status'      => 'ok',
            'deadline'    => strtotime($sesi['deadline_at']) * 1000,
            'pelanggaran' => (int) $sesi['pelanggaran'],
            'terkunci'    => (int) ($sesi['terkunci'] ?? 0),
            'punya_pin'   => $this->exam->hasPin($id_event),
            'kunci_keluar' => (int) $hasil['settings']['kunci_keluar'],
        ]);
    }

    /**
     * Status ringkas sesi: dipakai halaman ujian untuk tahu apakah
     * pengawas sudah membuka jeda dari panel admin.
     */
    public function status_sesi()
    {
        if (!$this->nonceValid()) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Sesi halaman kedaluwarsa.']);
        }

        $state = $this->exam->currentSession();
        if ($state['state'] === 'none') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'none', 'message' => 'Sesi ujian tidak ditemukan.']);
        }

        $sesi = $state['sesi'] ?? [];

        return $this->response->setJSON([
            'status'   => $state['state'],
            'terkunci' => (int) ($sesi['terkunci'] ?? 0),
            'sisa'     => isset($sesi['deadline_at']) ? max(0, strtotime($sesi['deadline_at']) - time()) : 0,
        ]);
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

    /**
     * @param bool $belumMulai tampilkan gerbang "Mulai Mengerjakan" tanpa
     *                         membuka sesi (waktu ujian belum berjalan)
     */
    protected function jalankanUjian(array $siswa, bool $belumMulai = false)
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

        if ($belumMulai) {
            $settings = $this->exam->eventSettings((int) $id_event);
            $sesi     = [
                'id_sesi'      => 0,
                'id_event'     => (int) $id_event,
                'pelanggaran'  => 0,
                'terkunci'     => 0,
                'deadline_at'  => null,
            ];
        } else {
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

            $sesi     = $hasil['sesi'];
            $settings = $hasil['settings'];
        }

        $db   = \Config\Database::connect();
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
            'settings'    => $settings,
            'nonce'       => $this->nonce(),
            'token'       => $this->exam->tokenFor($siswa),
            'deadline'    => $belumMulai ? 0 : strtotime($sesi['deadline_at']) * 1000, // JS pakai milidetik
            'pelanggaran' => (int) $sesi['pelanggaran'],
            'terkunci'    => (int) ($sesi['terkunci'] ?? 0),
            'kunci_keluar' => (int) $settings['kunci_keluar'],
            'punya_pin'   => $this->exam->hasPin((int) $id_event),
            'belum_mulai' => $belumMulai,
            'durasi'      => (int) $settings['durasi_teori'],
        ]);
    }

    /**
     * Halaman admin saat memindai kartu peserta siswa: tombol buka kunci saja.
     */
    protected function halamanAdminScan(array $siswa)
    {
        $db       = \Config\Database::connect();
        $id_siswa = (int) $siswa['id_siswa'];
        $id_event = (int) $this->exam->eventIdForSiswa($id_siswa);

        $sesi = $db->table('ujian_sesi')
            ->where(['id_siswa' => $id_siswa, 'status' => 'aktif'])
            ->orderBy('id_sesi', 'DESC')
            ->get()->getRowArray();

        $nilai = $db->table('nilai_teori')
            ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event])
            ->get()->getRowArray();

        $log = $db->table('ujian_log')
            ->where('id_siswa', $id_siswa)
            ->orderBy('id_log', 'DESC')
            ->get(10)->getResultArray();

        return view('ujian/admin_scan', [
            'siswa'  => $siswa,
            'sesi'   => $sesi,
            'nilai'  => $nilai,
            'log'    => $log,
            'token'  => $this->exam->tokenFor($siswa),
            'csrf'   => csrf_token(),
        ]);
    }

    protected function isAdminScan(): bool
    {
        $role = (string) session()->get('role');

        return session()->get('logged_in') && in_array($role, ['admin', 'penguji'], true);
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

        // Detik halaman benar-benar tidak terlihat (dikirim klien). Sengaja
        // dihitung ulang di sini: jeda singkat bukan alasan mengunci ujian.
        $detik = (int) $this->request->getPost('detik');

        $keterangan = trim((string) $this->request->getPost('keterangan'));
        $hasil = $this->exam->logViolation($cek['sesi'], $jenis, $detik > 0 ? $keterangan . ' (' . $detik . 's)' : $keterangan);

        $settings   = $this->exam->eventSettings((int) $cek['sesi']['id_event']);
        $terkunci   = false;

        // Keluar layar penuh = ujian dijeda. Berpindah aplikasi hanya dijeda
        // kalau lama; layar mati/notifikasi sekilas tidak boleh menghukum siswa.
        if ($settings['kunci_keluar'] === 1) {
            $alasan = null;
            if ($jenis === 'keluar_fullscreen') {
                $alasan = $jenis;
            } elseif ($jenis === 'pindah_tab' && $detik >= self::GRACE_DETIK) {
                $alasan = $jenis;
            }

            if ($alasan !== null) {
                $terkunci = $this->exam->lockSementara($cek['sesi'], $alasan);
            }
        }

        $siswa = \Config\Database::connect()->table('siswa')->where('id_siswa', (int) $cek['sesi']['id_siswa'])->get()->getRowArray();
        $token = $siswa ? $this->exam->tokenFor($siswa) : null;

        return $this->response->setJSON([
            'status'      => $hasil['locked'] ? 'locked' : 'ok',
            'pelanggaran' => $hasil['pelanggaran'],
            'batas'       => $hasil['batas'],
            'terkunci'    => $terkunci,
            'grace_detik' => self::GRACE_DETIK,
            'punya_pin'   => $this->exam->hasPin((int) $cek['sesi']['id_event']),
            'redirect'    => $hasil['locked'] ? base_url('ujian/status/' . $token) : null,
        ]);
    }

    /**
     * Buka jeda ujian dengan PIN pengawas yang diketik di perangkat siswa.
     * Dibatasi 5 percobaan salah per 10 menit per sesi.
     */
    public function buka_pin()
    {
        if (!$this->exam->ready()) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Skema ujian belum siap.']);
        }

        if (!$this->nonceValid()) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Sesi halaman kedaluwarsa. Muat ulang halaman ujian.']);
        }

        $state = $this->exam->currentSession();
        if ($state['state'] !== 'active') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Sesi ujian tidak aktif.']);
        }

        $sesi = $state['sesi'];
        if ((int) ($sesi['terkunci'] ?? 0) !== 1) {
            return $this->response->setJSON(['status' => 'ok', 'message' => 'Ujian tidak sedang dijeda.']);
        }

        if ($this->exam->pinAttempts((int) $sesi['id_sesi']) >= 5) {
            return $this->response->setStatusCode(429)->setJSON([
                'status'  => 'error',
                'message' => 'Terlalu banyak PIN salah. Panggil pengawas untuk membuka dari panel admin.',
            ]);
        }

        $pin = (string) $this->request->getPost('pin');

        if (!$this->exam->checkPin((int) $sesi['id_event'], $pin)) {
            $this->exam->logEvent($sesi, 'pin_salah', 'PIN pengawas salah');
            $sisa = max(0, 4 - $this->exam->pinAttempts((int) $sesi['id_sesi']));

            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'PIN salah. Sisa ' . $sisa . ' percobaan sebelum harus lewat panel pengawas.',
            ]);
        }

        $this->exam->unlockSementara((int) $sesi['id_sesi']);
        $this->exam->logEvent($sesi, 'dibuka_pin', 'Dibuka dengan PIN pengawas');

        return $this->response->setJSON([
            'status'     => 'ok',
            'message'    => 'Ujian dilanjutkan.',
            'sisa_waktu' => $this->exam->remaining($sesi),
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

        // Ujian dijeda (peserta keluar layar/aplikasi): hanya pengawas yang boleh membuka.
        if ((int) ($state['sesi']['terkunci'] ?? 0) === 1) {
            return ['error' => ['status' => 'terkunci', 'message' => 'Ujian dijeda. Minta pengawas membuka dengan PIN.']];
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
