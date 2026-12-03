<?php

namespace App\Controllers;

use App\Models\EventModel;

class Event extends BaseController
{
    protected $eventModel;

    public function __construct()
    {
        $this->eventModel = new EventModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Manajemen Session Event',
            'events' => $this->eventModel->orderBy('id_event', 'DESC')->findAll()
        ];
        return view('admin/event_index', $data);
    }

    // Prosedur Simpan Baru
    // Prosedur Simpan Baru
    public function store()
    {
        $this->eventModel->insert(array_merge([
            'nama_event'      => $this->request->getPost('nama_event'),
            'ketua'           => $this->request->getPost('ketua'),
            'tahun_pelajaran' => $this->request->getPost('tahun_pelajaran'),
            'tanggal_mulai'   => $this->request->getPost('tanggal_mulai'),
            'kapasitas_sesi'  => $this->request->getPost('kapasitas_sesi'),
            'is_teori'        => $this->request->getPost('is_teori'), // <-- Tambahan baru
            'is_active'       => 0
        ], $this->examFields()));
        return redirect()->to('/event')->with('success', 'Event baru berhasil ditambahkan.');
    }

    // Prosedur Update Data
    public function update($id)
    {
        $this->eventModel->update($id, array_merge([
            'nama_event'      => $this->request->getPost('nama_event'),
            'ketua'           => $this->request->getPost('ketua'),
            'tahun_pelajaran' => $this->request->getPost('tahun_pelajaran'),
            'tanggal_mulai'   => $this->request->getPost('tanggal_mulai'),
            'kapasitas_sesi'  => $this->request->getPost('kapasitas_sesi'),
            'is_teori'        => $this->request->getPost('is_teori'), // <-- Tambahan baru
        ], $this->examFields()));
        return redirect()->to('/event')->with('success', 'Data event berhasil diperbarui.');
    }

    /**
     * Pengaturan keamanan ujian. Hanya dikirim kalau kolomnya sudah ada,
     * supaya form tetap jalan sebelum patch SQL dijalankan di hosting.
     */
    protected function examFields(): array
    {
        $db = \Config\Database::connect();
        if (!$db->fieldExists('durasi_teori', 'events')) {
            return [];
        }

        $angka = static function ($v, $min, $max, $default) {
            $v = (int) $v;
            return ($v < $min || $v > $max) ? $default : $v;
        };

        $fields = [
            'durasi_teori'      => $angka($this->request->getPost('durasi_teori'), 5, 300, 60),
            'mode_ketat'        => $this->request->getPost('mode_ketat') === '1' ? 1 : 0,
            'batas_pelanggaran' => $angka($this->request->getPost('batas_pelanggaran'), 1, 50, 5),
            'izin_token_lama'   => $this->request->getPost('izin_token_lama') === '1' ? 1 : 0,
        ];

        if ($db->fieldExists('kunci_keluar', 'events')) {
            $fields['kunci_keluar'] = $this->request->getPost('kunci_keluar') === '0' ? 0 : 1;
        }

        // PIN pengawas: kosong = tidak diubah, "hapus" = hapus PIN.
        if ($db->fieldExists('pin_pengawas', 'events')) {
            $pin = trim((string) $this->request->getPost('pin_pengawas'));
            if (strtolower($pin) === 'hapus') {
                $fields['pin_pengawas'] = null;
            } elseif ($pin !== '') {
                $angkaPin = preg_replace('/\D/', '', $pin);
                if (strlen($angkaPin) >= 4 && strlen($angkaPin) <= 8) {
                    $fields['pin_pengawas'] = password_hash($angkaPin, PASSWORD_DEFAULT);
                }
            }
        }

        return $fields;
    }

    public function activate($id)
    {
        $this->eventModel->where('id_event >', 0)->set(['is_active' => 0])->update();
        $this->eventModel->update($id, ['is_active' => 1]);

        $event = $this->eventModel->find($id);

        // --- SIMPAN KAPASITAS & STATUS TEORI KE SESSION ---
        session()->set([
            'active_event_id'         => $event['id_event'],
            'nama_event'              => $event['nama_event'], // disesuaikan dengan view rekap kamu
            'active_event_capacity'   => $event['kapasitas_sesi'],
            'is_teori'                => $event['is_teori'] // <-- Tambahan baru (0 atau 1)
        ]);

        return redirect()->to('/event')->with('success', 'Event "' . $event['nama_event'] . '" sekarang aktif.');
    }

    public function delete($id)
    {
        $this->eventModel->delete($id);
        return redirect()->to('/event')->with('success', 'Event dihapus.');
    }
}
