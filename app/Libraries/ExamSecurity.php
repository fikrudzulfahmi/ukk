<?php

namespace App\Libraries;

use Config\Database;

/**
 * Keamanan ujian teori: token acak, sesi server-side, deadline, log pelanggaran.
 *
 * Prinsip: server pemegang kebenaran. Browser hanya menampilkan sisa waktu dan
 * mengirim sinyal; tidak ada keputusan lock yang diambil dari sisi client.
 */
class ExamSecurity
{
    /** @var \CodeIgniter\Database\BaseConnection */
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    /**
     * Apakah skema baru sudah terpasang (patch SQL / migration)?
     */
    public function ready(): bool
    {
        static $ready = null;
        if ($ready !== null) {
            return $ready;
        }

        try {
            $ready = $this->db->tableExists('ujian_sesi')
                && $this->db->tableExists('ujian_log')
                && $this->db->fieldExists('token_ujian', 'siswa');
        } catch (\Throwable $e) {
            $ready = false;
        }

        return $ready;
    }

    /**
     * Ambil (atau buat) token ujian acak untuk siswa.
     */
    public function tokenFor(array $siswa): ?string
    {
        if (!empty($siswa['token_ujian'])) {
            return $siswa['token_ujian'];
        }
        if (!$this->ready()) {
            return null;
        }

        for ($i = 0; $i < 5; $i++) {
            $token = bin2hex(random_bytes(16));
            $dipakai = $this->db->table('siswa')->where('token_ujian', $token)->countAllResults();
            if ($dipakai > 0) {
                continue;
            }

            $this->db->table('siswa')->where('id_siswa', $siswa['id_siswa'])->update(['token_ujian' => $token]);

            return $token;
        }

        return null;
    }

    public function siswaByToken(string $token): ?array
    {
        if (!$this->ready() || $token === '') {
            return null;
        }

        $siswa = $this->db->table('siswa')->where('token_ujian', $token)->get()->getRowArray();

        return $siswa ?: null;
    }

    /**
     * Pengaturan ujian milik event, dengan nilai default kalau kolom belum ada.
     */
    public function eventSettings(int $id_event): array
    {
        $event = $this->db->table('events')->where('id_event', $id_event)->get()->getRowArray() ?: [];

        $durasi = isset($event['durasi_teori']) && (int) $event['durasi_teori'] > 0
            ? (int) $event['durasi_teori']
            : 60;

        return [
            'id_event'          => $id_event,
            'nama_event'        => $event['nama_event'] ?? '-',
            'durasi_teori'      => $durasi,
            'mode_ketat'        => (int) ($event['mode_ketat'] ?? 0),
            'batas_pelanggaran' => isset($event['batas_pelanggaran']) && (int) $event['batas_pelanggaran'] > 0
                ? (int) $event['batas_pelanggaran']
                : 5,
            'izin_token_lama'   => (int) ($event['izin_token_lama'] ?? 0),
            // Kunci-sementara (anti-curang BYOD): keluar layar/aplikasi = ujian
            // dijeda sampai pengawas membuka. Default aktif.
            'kunci_keluar'      => array_key_exists('kunci_keluar', $event) ? (int) $event['kunci_keluar'] : 1,
            'pin_pengawas'      => (string) ($event['pin_pengawas'] ?? ''),
        ];
    }

    /**
     * Apakah event sudah punya PIN pengawas (untuk membuka ujian yang dijeda)?
     */
    public function hasPin(int $id_event): bool
    {
        try {
            $event = $this->db->table('events')->select('pin_pengawas')->where('id_event', $id_event)->get()->getRowArray();
        } catch (\Throwable $e) {
            return false;
        }

        return $event !== null && trim((string) ($event['pin_pengawas'] ?? '')) !== '';
    }

    /**
     * Simpan PIN pengawas (hash). PIN kosong = fitur PIN dimatikan.
     */
    public function setPin(int $id_event, ?string $pin): bool
    {
        $pin = $pin === null ? '' : preg_replace('/\D/', '', $pin);

        try {
            if ($pin === '') {
                $this->db->table('events')->where('id_event', $id_event)->update(['pin_pengawas' => null]);

                return true;
            }

            $this->db->table('events')->where('id_event', $id_event)
                ->update(['pin_pengawas' => password_hash($pin, PASSWORD_DEFAULT)]);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Cocokkan PIN pengawas. Mendukung nilai lama yang belum di-hash.
     */
    public function checkPin(int $id_event, string $pin): bool
    {
        $pin = preg_replace('/\D/', '', $pin);
        if ($pin === '') {
            return false;
        }

        try {
            $event = $this->db->table('events')->select('pin_pengawas')->where('id_event', $id_event)->get()->getRowArray();
        } catch (\Throwable $e) {
            return false;
        }

        $simpan = trim((string) ($event['pin_pengawas'] ?? ''));
        if ($simpan === '') {
            return false;
        }

        if (str_starts_with($simpan, '$2y$') || str_starts_with($simpan, '$argon')) {
            return password_verify($pin, $simpan);
        }

        // Nilai lama / diisi manual di DB: cocokkan apa adanya, lalu di-hash ulang.
        if (hash_equals($simpan, $pin)) {
            $this->setPin($id_event, $pin);

            return true;
        }

        return false;
    }

    /**
     * Jeda ujian: soal ditutup sampai pengawas membuka (PIN / panel admin).
     * Waktu tetap berjalan karena deadline tidak disentuh.
     */
    public function lockSementara(array $sesi, string $alasan): bool
    {
        try {
            if ($this->fieldExists('ujian_sesi', 'terkunci') === false) {
                return false;
            }

            $sekarang = date('Y-m-d H:i:s');
            $this->db->table('ujian_sesi')
                ->where('id_sesi', (int) $sesi['id_sesi'])
                ->where('terkunci', 0)
                ->update([
                    'terkunci'         => 1,
                    'terkunci_at'      => $sekarang,
                    'terkunci_alasan'  => mb_substr($alasan, 0, 60),
                ]);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function unlockSementara(int $id_sesi): bool
    {
        try {
            if ($this->fieldExists('ujian_sesi', 'terkunci') === false) {
                return false;
            }

            $this->db->table('ujian_sesi')->where('id_sesi', $id_sesi)->update([
                'terkunci'        => 0,
                'terkunci_at'     => null,
                'terkunci_alasan' => null,
            ]);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Berapa kali PIN salah dicoba untuk sesi ini dalam 10 menit terakhir.
     */
    public function pinAttempts(int $id_sesi): int
    {
        try {
            return $this->db->table('ujian_log')
                ->where(['id_sesi' => $id_sesi, 'jenis' => 'pin_salah'])
                ->where('created_at >=', date('Y-m-d H:i:s', time() - 600))
                ->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function fieldExists(string $table, string $field): bool
    {
        try {
            return (bool) $this->db->fieldExists($field, $table);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Event yang harus dipakai siswa: penjadwalan terbaru, atau event aktif.
     */
    public function eventIdForSiswa(int $id_siswa): ?int
    {
        $jadwal = $this->db->table('penjadwalan')
            ->select('id_event')
            ->where('id_siswa', $id_siswa)
            ->orderBy('id_jadwal', 'DESC')
            ->get()->getRowArray();

        if ($jadwal) {
            return (int) $jadwal['id_event'];
        }

        $aktif = $this->db->table('events')->where('is_active', 1)->get()->getRowArray();

        return $aktif ? (int) $aktif['id_event'] : null;
    }

    /**
     * Buka sesi ujian untuk siswa.
     *
     * @return array{state: string, sesi?: array, settings?: array}
     *         state: active | locked | selesai
     */
    public function openSession(array $siswa, int $id_event, ?string $ip = null, ?string $ua = null): array
    {
        $settings = $this->eventSettings($id_event);
        $id_siswa = (int) $siswa['id_siswa'];
        $now      = date('Y-m-d H:i:s');
        $device   = $this->deviceId();

        // Sumber kebenaran "ujian terkunci": nilai_teori.is_locked.
        // Admin membuka kunci = set is_locked 0, jadi alur ini otomatis mengizinkan sesi baru.
        $nilai = $this->db->table('nilai_teori')
            ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event])
            ->get()->getRowArray();

        if ($nilai && (int) $nilai['is_locked'] === 1) {
            $sesi = $this->db->table('ujian_sesi')
                ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event])
                ->orderBy('id_sesi', 'DESC')
                ->get()->getRowArray() ?? [];

            return [
                'state'    => 'selesai',
                'sesi'     => $sesi,
                'settings' => $settings,
                'nilai'    => (float) $nilai['nilai_angka'],
            ];
        }

        // Sesi aktif yang masih hidup → pakai lagi (refresh tidak mereset waktu)
        $sesi = $this->db->table('ujian_sesi')
            ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event, 'status' => 'aktif'])
            ->orderBy('id_sesi', 'DESC')
            ->get()->getRowArray();

        if ($sesi) {
            if (strtotime($sesi['deadline_at']) <= time()) {
                $sesi = $this->finish($sesi, $settings);

                return [
                    'state'    => 'selesai',
                    'sesi'     => $sesi,
                    'settings' => $settings,
                    'nilai'    => $this->score($id_siswa, $id_event),
                ];
            }

            // Perangkat lain membuka link yang sama: sesi lama ditutup, perangkat
            // lama otomatis tidak bisa menyimpan jawaban lagi. Sisa waktu tidak
            // direset agar tidak bisa dipakai menambah durasi ujian.
            if (! empty($sesi['device']) && $device && ! hash_equals($sesi['device'], $device)) {
                $this->db->table('ujian_sesi')
                    ->where('id_sesi', (int) $sesi['id_sesi'])
                    ->update(['status' => 'digantikan']);

                $baru = [
                    'id_siswa'    => $id_siswa,
                    'id_event'    => $id_event,
                    'mulai_at'    => $now,
                    'deadline_at' => $sesi['deadline_at'],
                    'pelanggaran' => (int) ($sesi['pelanggaran'] ?? 0),
                    'is_locked'   => 0,
                    'ip'          => $ip ? mb_substr($ip, 0, 45) : null,
                    'user_agent'  => $ua ? mb_substr($ua, 0, 255) : null,
                    'device'      => $device,
                    'status'      => 'aktif',
                ];

                $this->db->table('ujian_sesi')->insert($baru);
                $baru['id_sesi'] = (int) $this->db->insertID();
                $this->bindSession($baru, $siswa, $settings);

                return ['state' => 'active', 'sesi' => $baru, 'settings' => $settings];
            }

            $this->bindSession($sesi, $siswa, $settings);

            return ['state' => 'active', 'sesi' => $sesi, 'settings' => $settings];
        }

        // Sesi baru: tutup sesi aktif lain milik siswa ini (satu perangkat saja)
        $this->db->table('ujian_sesi')
            ->where(['id_siswa' => $id_siswa, 'status' => 'aktif'])
            ->update(['status' => 'digantikan']);

        $baru = [
            'id_siswa'    => $id_siswa,
            'id_event'    => $id_event,
            'mulai_at'    => $now,
            'deadline_at' => date('Y-m-d H:i:s', time() + $settings['durasi_teori'] * 60),
            'pelanggaran' => 0,
            'is_locked'   => 0,
            'ip'          => $ip ? mb_substr($ip, 0, 45) : null,
            'user_agent'  => $ua ? mb_substr($ua, 0, 255) : null,
            'device'      => $device,
            'status'      => 'aktif',
        ];

        $this->db->table('ujian_sesi')->insert($baru);
        $baru['id_sesi'] = (int) $this->db->insertID();

        $this->bindSession($baru, $siswa, $settings);

        return ['state' => 'active', 'sesi' => $baru, 'settings' => $settings];
    }

    protected function bindSession(array $sesi, array $siswa, array $settings): void
    {
        session()->set('ujian', [
            'id_sesi'   => (int) $sesi['id_sesi'],
            'id_siswa'  => (int) $siswa['id_siswa'],
            'id_event'  => (int) $sesi['id_event'],
            'deadline'  => $sesi['deadline_at'],
            'mode_ketat' => $settings['mode_ketat'],
        ]);
    }

    /**
     * Sesi yang sedang aktif menurut session browser ini.
     *
     * @return array{state: string, sesi?: array, settings?: array, siswa?: array}
     */
    public function currentSession(): array
    {
        $bind = session()->get('ujian');
        if (!$bind || empty($bind['id_sesi'])) {
            return ['state' => 'none'];
        }

        $sesi = $this->db->table('ujian_sesi')->where('id_sesi', $bind['id_sesi'])->get()->getRowArray();
        if (!$sesi) {
            session()->remove('ujian');

            return ['state' => 'none'];
        }

        $settings = $this->eventSettings((int) $sesi['id_event']);

        if ((int) $sesi['is_locked'] === 1 || $sesi['selesai_at'] !== null) {
            return ['state' => 'selesai', 'sesi' => $sesi, 'settings' => $settings];
        }

        // Sesi digantikan perangkat lain
        if ($sesi['status'] !== 'aktif') {
            return ['state' => 'digantikan', 'sesi' => $sesi, 'settings' => $settings];
        }

        if (strtotime($sesi['deadline_at']) <= time()) {
            $sesi = $this->finish($sesi, $settings);

            return ['state' => 'selesai', 'sesi' => $sesi, 'settings' => $settings];
        }

        return ['state' => 'active', 'sesi' => $sesi, 'settings' => $settings];
    }

    public function remaining(array $sesi): int
    {
        return max(0, strtotime($sesi['deadline_at']) - time());
    }

    /**
     * Identitas perangkat = hash id session PHP. Dipakai agar link ujian yang
     * dibuka di perangkat kedua mengambil alih sesi, bukan berjalan paralel.
     */
    private function deviceId(): ?string
    {
        $sid = session_id();

        return $sid ? substr(hash('sha256', $sid), 0, 32) : null;
    }

    /**
     * Tutup sesi aktif yang sudah lewat deadline. Dipakai halaman status/hasil
     * supaya siswa yang menutup browser tetap mendapat nilai dan kunci.
     */
    public function finalizeIfExpired(int $id_siswa, int $id_event): void
    {
        $sesi = $this->db->table('ujian_sesi')
            ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event, 'status' => 'aktif'])
            ->orderBy('id_sesi', 'DESC')
            ->get(1)->getRowArray();

        if ($sesi && strtotime($sesi['deadline_at']) <= time()) {
            $this->finish($sesi);
        }
    }

    /**
     * Catat kejadian ke ujian_log TANPA menambah hitungan pelanggaran.
     * Dipakai untuk PIN salah / dibuka pengawas (audit, bukan hukuman).
     */
    public function logEvent(array $sesi, string $jenis, ?string $keterangan = null): void
    {
        try {
            $this->db->table('ujian_log')->insert([
                'id_sesi'    => (int) $sesi['id_sesi'],
                'id_siswa'   => (int) $sesi['id_siswa'],
                'jenis'      => mb_substr($jenis, 0, 40),
                'keterangan' => $keterangan ? mb_substr($keterangan, 0, 255) : null,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // log tidak boleh menggagalkan alur ujian
        }
    }

    /**
     * Catat pelanggaran dari server (tidak bisa dihapus siswa).
     *
     * @return array{locked: bool, pelanggaran: int, batas: int}
     */
    public function logViolation(array $sesi, string $jenis, ?string $keterangan = null): array
    {
        $settings = $this->eventSettings((int) $sesi['id_event']);

        $this->db->table('ujian_log')->insert([
            'id_sesi'    => (int) $sesi['id_sesi'],
            'id_siswa'   => (int) $sesi['id_siswa'],
            'jenis'      => mb_substr($jenis, 0, 40),
            'keterangan' => $keterangan ? mb_substr($keterangan, 0, 255) : null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->db->table('ujian_sesi')
            ->where('id_sesi', (int) $sesi['id_sesi'])
            ->set('pelanggaran', 'pelanggaran + 1', false)
            ->update();

        $sesi = $this->db->table('ujian_sesi')->where('id_sesi', (int) $sesi['id_sesi'])->get()->getRowArray();
        $jumlah = (int) ($sesi['pelanggaran'] ?? 0);

        $locked = false;
        if ($settings['mode_ketat'] === 1 && $jumlah >= $settings['batas_pelanggaran']) {
            $this->finish($sesi, $settings);
            $locked = true;
        }

        return [
            'locked'       => $locked,
            'pelanggaran'  => $jumlah,
            'batas'        => $settings['batas_pelanggaran'],
        ];
    }

    /**
     * Hitung nilai akhir dari jawaban tersimpan (server-side, bukan dari client).
     */
    public function score(int $id_siswa, int $id_event): float
    {
        $total = $this->db->table('soal_teori')->where('id_event', $id_event)->countAllResults();

        if ($total <= 0) {
            return 0.0;
        }

        $benar = $this->db->table('jawaban_siswa')
            ->join('soal_teori', 'soal_teori.id_soal = jawaban_siswa.id_soal')
            ->where([
                'jawaban_siswa.id_siswa' => $id_siswa,
                'soal_teori.id_event'    => $id_event,
                'jawaban_siswa.is_benar' => 1,
            ])
            ->countAllResults();

        return round(($benar / $total) * 100, 2);
    }

    /**
     * Kunci ujian: hitung nilai, simpan ke nilai_teori, tandai sesi selesai.
     * Idempoten — aman dipanggil berkali-kali.
     */
    public function finish(array $sesi, ?array $settings = null): array
    {
        if ($sesi['selesai_at'] !== null && (int) $sesi['is_locked'] === 1) {
            return $sesi;
        }

        $settings = $settings ?? $this->eventSettings((int) $sesi['id_event']);
        $id_siswa = (int) $sesi['id_siswa'];
        $id_event = (int) $sesi['id_event'];
        $nilai    = $this->score($id_siswa, $id_event);
        $now      = date('Y-m-d H:i:s');

        $existing = $this->db->table('nilai_teori')
            ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event])
            ->get()->getRowArray();

        if ($existing) {
            $this->db->table('nilai_teori')
                ->where('id_teori', $existing['id_teori'])
                ->update(['nilai_angka' => $nilai, 'is_locked' => 1]);
        } else {
            $this->db->table('nilai_teori')->insert([
                'id_siswa'    => $id_siswa,
                'id_event'    => $id_event,
                'nilai_angka' => $nilai,
                'is_locked'   => 1,
            ]);
        }

        $this->db->table('ujian_sesi')->where('id_sesi', (int) $sesi['id_sesi'])->update([
            'selesai_at' => $now,
            'is_locked'  => 1,
            'status'     => 'selesai',
        ]);

        $sesi['selesai_at'] = $now;
        $sesi['is_locked']  = 1;
        $sesi['status']     = 'selesai';
        $sesi['nilai']      = $nilai;

        return $sesi;
    }

    /**
     * Admin membuka kembali ujian siswa: nilai tidak dihapus, sesi baru dibuat
     * saat siswa membuka link lagi (dengan sisa waktu penuh).
     */
    public function reopen(int $id_siswa, int $id_event): void
    {
        $this->db->table('nilai_teori')
            ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event])
            ->update(['is_locked' => 0]);

        // Sesi lama ditandai digantikan (riwayat is_locked tetap disimpan).
        // Sesi baru dengan sisa waktu penuh dibuat saat siswa membuka link lagi.
        $this->db->table('ujian_sesi')
            ->where(['id_siswa' => $id_siswa, 'id_event' => $id_event])
            ->whereIn('status', ['aktif', 'selesai'])
            ->update(['status' => 'digantikan']);
    }
}
