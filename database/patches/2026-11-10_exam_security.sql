-- ============================================================
-- Patch keamanan ujian teori UKK TSM
-- Jalankan di phpMyAdmin (database hosting) SEBELUM memakai fitur baru.
-- Aman dijalankan berulang? Tidak sepenuhnya (ALTER akan error kalau kolom
-- sudah ada) — jalankan sekali saja. Error "Duplicate column name" = sudah ada,
-- lanjutkan ke perintah berikutnya.
-- ============================================================

-- 1. Token ujian acak per siswa (mengganti md5(nisn))
ALTER TABLE siswa
  ADD COLUMN token_ujian VARCHAR(32) NULL AFTER nisn,
  ADD UNIQUE KEY uniq_token_ujian (token_ujian);

-- 2. Pengaturan ujian per event
ALTER TABLE events
  ADD COLUMN durasi_teori INT NOT NULL DEFAULT 60,
  ADD COLUMN mode_ketat TINYINT NOT NULL DEFAULT 0,
  ADD COLUMN batas_pelanggaran INT NOT NULL DEFAULT 5,
  ADD COLUMN izin_token_lama TINYINT NOT NULL DEFAULT 0;

-- 3. Sesi ujian (server authoritative: deadline, status, jumlah pelanggaran)
CREATE TABLE IF NOT EXISTS ujian_sesi (
  id_sesi INT(11) NOT NULL AUTO_INCREMENT,
  id_siswa INT(11) NOT NULL,
  id_event INT(11) NOT NULL,
  mulai_at DATETIME NOT NULL,
  deadline_at DATETIME NOT NULL,
  selesai_at DATETIME NULL,
  pelanggaran INT NOT NULL DEFAULT 0,
  is_locked TINYINT NOT NULL DEFAULT 0,
  ip VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  device VARCHAR(32) NULL,
  status ENUM('aktif','selesai','digantikan') NOT NULL DEFAULT 'aktif',
  PRIMARY KEY (id_sesi),
  KEY idx_siswa_event (id_siswa, id_event),
  KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3b. Kalau tabel ujian_sesi sudah dibuat versi sebelumnya (tanpa kolom device):
-- ALTER TABLE ujian_sesi ADD COLUMN device VARCHAR(32) NULL AFTER user_agent;

-- 4. Log pelanggaran (tidak bisa dihapus siswa)
CREATE TABLE IF NOT EXISTS ujian_log (
  id_log INT(11) NOT NULL AUTO_INCREMENT,
  id_sesi INT(11) NOT NULL,
  id_siswa INT(11) NOT NULL,
  jenis VARCHAR(40) NOT NULL,
  keterangan VARCHAR(255) NULL,
  created_at DATETIME NOT NULL,
  PRIMARY KEY (id_log),
  KEY idx_sesi (id_sesi),
  KEY idx_siswa (id_siswa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Bersihkan jawaban ganda sebelum (opsional) memasang unique index.
--    Cek dulu: SELECT id_siswa, id_soal, COUNT(*) c FROM jawaban_siswa
--              GROUP BY id_siswa, id_soal HAVING c > 1;
--    Kalau hasilnya kosong, unique index bisa dipasang:
-- ALTER TABLE jawaban_siswa ADD UNIQUE KEY uniq_jawaban (id_siswa, id_soal);

-- 6. Backfill token untuk siswa yang sudah ada (32 hex, acak, unik)
--    Jalankan sekali; baris yang token_ujian-nya NULL akan dapat token acak.
UPDATE siswa
SET token_ujian = SUBSTRING(REPLACE(UUID(), '-', ''), 1, 32)
WHERE token_ujian IS NULL OR token_ujian = '';
