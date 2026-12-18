-- ============================================================
-- MIGRASI : pakai database Tugas13 yang SUDAH ADA (data lama tetap aman)
-- phpMyAdmin > pilih database "dbartevia_gallery" > tab SQL > tempel > Go
-- ============================================================
ALTER TABLE daftar_koleksi
    ADD COLUMN IF NOT EXISTS gambar_cover         VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS nama_seniman         VARCHAR(100) NOT NULL DEFAULT '-' AFTER judul_koleksi,
    ADD COLUMN IF NOT EXISTS medium_teknik        VARCHAR(100) NULL AFTER nama_seniman,
    ADD COLUMN IF NOT EXISTS ruang_pamer          VARCHAR(50)  NULL AFTER kategori_koleksi,
    ADD COLUMN IF NOT EXISTS deskripsi_kuratorial TEXT         NULL AFTER ruang_pamer;

-- tahun: YEAR hanya bisa 1901-2155, ganti SMALLINT agar tahun seperti 1503 / 1851 tersimpan
ALTER TABLE daftar_koleksi MODIFY tahun_perolehan SMALLINT NULL;

-- tabel akun kurator (login dibaca dari database)
CREATE TABLE IF NOT EXISTS kurator (
    id_kurator    INT          NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)  NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    nama_lengkap  VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_kurator),
    UNIQUE KEY uq_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- akun: admin / artevia123
INSERT IGNORE INTO kurator (username, password_hash, nama_lengkap) VALUES
('admin', '$6$Art3viaSalt1234$aDuTuZfNbpbAUJ74hmWae2eEzfwZl5hIYIKFpwvQJUBo4QZIOyb64Y/NWfa362I78s2t4UPlQ7Yeorynzhims.', 'Kurator Galeri');
