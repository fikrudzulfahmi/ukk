<?php

namespace App\Controllers;

use App\Libraries\ExamSecurity;

/**
 * Panel pengawasan ujian teori.
 *
 * Tujuan: pengawas bisa membuka ujian yang dijeda (peserta keluar layar penuh
 * atau berpindah aplikasi) tanpa harus memegang perangkat peserta.
 */
class Pengawasan extends BaseController
{
    /** @var ExamSecurity */
    protected $exam;

    public function __construct()
    {
        $this->exam = new ExamSecurity();
    }

    public function index()
    {
        if (!$this->bolehMasuk()) {
            return redirect()->to('/dashboard')->with('error', 'Hanya pengawas yang bisa membuka panel ini.');
        }

        $db = \Config\Database::connect();

        if (!$this->exam->ready()) {
            return redirect()->to('/dashboard')->with('error', 'Skema keamanan ujian belum terpasang.');
        }

        $adaKolomJeda = $this->exam->fieldExists('ujian_sesi', 'terkunci');

        $builder = $db->table('ujian_sesi s')
            ->select('s.*, sw.nama_siswa, sw.kelas, sw.nisn, e.nama_event')
            ->join('siswa sw', 'sw.id_siswa = s.id_siswa', 'left')
            ->join('events e', 'e.id_event = s.id_event', 'left')
            ->where('s.status', 'aktif');

        if ($adaKolomJeda) {
            $builder->orderBy('s.terkunci', 'DESC');
        }

        $sesi = $builder->orderBy('s.mulai_at', 'DESC')->get()->getResultArray();

        $sekarang = time();
        $aktif    = [];
        $dijeda   = 0;

        foreach ($sesi as $s) {
            $sisa = max(0, strtotime($s['deadline_at']) - $sekarang);
            $s['sisa']      = $sisa;
            $s['terkunci']  = (int) ($s['terkunci'] ?? 0);
            if ($s['terkunci'] === 1) {
                $dijeda++;
            }
            $s['punya_pin'] = $this->exam->hasPin((int) $s['id_event']);
            if ($sisa > 0) {
                $aktif[] = $s;
            }
        }

        return view('admin/pengawasan_index', [
            'sesi'    => $aktif,
            'dijeda'  => $dijeda,
            'adaJeda' => $adaKolomJeda,
        ]);
    }

    /**
     * Buka jeda satu sesi (tombol di panel / hasil scan kartu peserta).
     */
    public function buka($id_sesi = null)
    {
        if (!$this->bolehMasuk()) {
            return redirect()->to('/dashboard')->with('error', 'Hanya pengawas yang bisa membuka ujian.');
        }

        $db   = \Config\Database::connect();
        $sesi = $db->table('ujian_sesi')->where('id_sesi', (int) $id_sesi)->get()->getRowArray();

        if (!$sesi) {
            return redirect()->to('/pengawasan')->with('error', 'Sesi ujian tidak ditemukan.');
        }

        $this->exam->unlockSementara((int) $sesi['id_sesi']);
        $this->exam->logEvent($sesi, 'dibuka_admin', 'Dibuka oleh ' . (string) session()->get('nama_lengkap'));

        return redirect()->to('/pengawasan')->with('success', 'Ujian siswa berhasil dilanjutkan.');
    }

    protected function bolehMasuk(): bool
    {
        $role = (string) session()->get('role');

        return (bool) session()->get('logged_in') && in_array($role, ['admin', 'penguji'], true);
    }
}
