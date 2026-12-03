<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Keamanan ujian teori: token acak, sesi server-side, log pelanggaran.
 * Padanan SQL manual: database/patches/2026-11-10_exam_security.sql
 */
class ExamSecurity extends Migration
{
    public function up()
    {
        $this->forge->addColumn('siswa', [
            'token_ujian' => [
                'type'       => 'VARCHAR',
                'constraint' => 32,
                'null'       => true,
                'after'      => 'nisn',
            ],
        ]);

        $this->forge->addKey('uniq_token_ujian');
        // addKey hanya berlaku untuk createTable; unique index dipasang via SQL mentah
        $this->db->query('ALTER TABLE siswa ADD UNIQUE KEY uniq_token_ujian (token_ujian)');

        $this->forge->addColumn('events', [
            'durasi_teori' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 60,
            ],
            'mode_ketat' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'batas_pelanggaran' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 5,
            ],
            'izin_token_lama' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
        ]);

        $this->forge->addField([
            'id_sesi' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'id_siswa' => ['type' => 'INT', 'constraint' => 11],
            'id_event' => ['type' => 'INT', 'constraint' => 11],
            'mulai_at' => ['type' => 'DATETIME'],
            'deadline_at' => ['type' => 'DATETIME'],
            'selesai_at' => ['type' => 'DATETIME', 'null' => true],
            'pelanggaran' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_locked' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'ip' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_agent' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'device'     => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'status' => ['type' => "ENUM('aktif','selesai','digantikan')", 'default' => 'aktif'],
        ]);
        $this->forge->addKey('id_sesi', true);
        $this->forge->addKey('idx_siswa_event', false);
        $this->forge->createTable('ujian_sesi', true);

        $this->forge->addField([
            'id_log' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
            'id_sesi' => ['type' => 'INT', 'constraint' => 11],
            'id_siswa' => ['type' => 'INT', 'constraint' => 11],
            'jenis' => ['type' => 'VARCHAR', 'constraint' => 40],
            'keterangan' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id_log', true);
        $this->forge->createTable('ujian_log', true);
    }

    public function down()
    {
        $this->forge->dropTable('ujian_log', true);
        $this->forge->dropTable('ujian_sesi', true);
        $this->forge->dropColumn('events', ['durasi_teori', 'mode_ketat', 'batas_pelanggaran', 'izin_token_lama']);
        $this->db->query('ALTER TABLE siswa DROP INDEX uniq_token_ujian');
        $this->forge->dropColumn('siswa', 'token_ujian');
    }
}
