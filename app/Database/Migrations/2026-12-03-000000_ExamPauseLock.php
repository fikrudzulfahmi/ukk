<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Kunci-jeda ujian: peserta yang keluar layar penuh / pindah aplikasi
 * dijeda sampai pengawas membuka (PIN event atau panel Pengawasan).
 * Padanan SQL manual: database/patches/2026-12-03_exam_pause_lock.sql
 */
class ExamPauseLock extends Migration
{
    public function up()
    {
        if (!$this->db->fieldExists('kunci_keluar', 'events')) {
            $this->forge->addColumn('events', [
                'kunci_keluar' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'pin_pengawas' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
            ]);
        }

        if (!$this->db->fieldExists('terkunci', 'ujian_sesi')) {
            $this->forge->addColumn('ujian_sesi', [
                'terkunci' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'terkunci_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'terkunci_alasan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 60,
                    'null'       => true,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('terkunci', 'ujian_sesi')) {
            $this->forge->dropColumn('ujian_sesi', ['terkunci', 'terkunci_at', 'terkunci_alasan']);
        }
        if ($this->db->fieldExists('pin_pengawas', 'events')) {
            $this->forge->dropColumn('events', ['pin_pengawas', 'kunci_keluar']);
        }
    }
}
