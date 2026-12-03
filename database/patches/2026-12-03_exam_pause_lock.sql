-- ============================================================
-- Patch 2: kunci-jeda ujian teori UKK (anti-curang BYOD)
--
-- Jalankan di phpMyAdmin kalau deploy tidak menjalankan
-- database/patches/apply_exam_security.php. Aman dijalankan berulang?
-- Tidak — ALTER akan error "Duplicate column name" kalau kolom sudah ada.
-- Error itu artinya kolom sudah terpasang; lanjutkan baris berikutnya.
--
-- Cara kerja: saat peserta keluar layar penuh / berpindah aplikasi,
-- server menandai sesi dijeda (terkunci = 1). Soal ditutup, timer tetap
-- berjalan, dan hanya pengawas (PIN event atau panel Pengawasan) yang
-- bisa melanjutkan. Deadline tidak berubah.
-- ============================================================

-- 1. Pengaturan per event
ALTER TABLE events
  ADD COLUMN kunci_keluar TINYINT NOT NULL DEFAULT 1,
  ADD COLUMN pin_pengawas VARCHAR(255) NULL;

-- 2. Status jeda per sesi ujian
ALTER TABLE ujian_sesi
  ADD COLUMN terkunci TINYINT NOT NULL DEFAULT 0 AFTER device,
  ADD COLUMN terkunci_at DATETIME NULL AFTER terkunci,
  ADD COLUMN terkunci_alasan VARCHAR(60) NULL AFTER terkunci_at;

-- 3. Set PIN pengawas (hash bcrypt). Ganti 123456 dengan PIN Anda.
--    Lewati langkah ini kalau PIN diatur dari menu Session Event.
-- UPDATE events SET pin_pengawas = '$2y$10$CONTOH_HASH_BCRYPT' WHERE is_active = 1;
