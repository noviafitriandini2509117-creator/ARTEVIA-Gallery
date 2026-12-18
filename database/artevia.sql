-- ============================================================
-- Artévia Gallery : basis data LENGKAP
-- Cara: phpMyAdmin > tab "Import" > pilih file ini > Go
--       (atau tab SQL > tempel seluruh isi file ini > Go)
-- ============================================================
CREATE DATABASE IF NOT EXISTS dbartevia_gallery CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE dbartevia_gallery;

-- Tabel koleksi karya seni
CREATE TABLE IF NOT EXISTS daftar_koleksi (
    id_koleksi           INT          NOT NULL AUTO_INCREMENT,
    nomor_inventaris     VARCHAR(30)  NOT NULL,
    judul_koleksi        VARCHAR(150) NOT NULL,
    nama_seniman         VARCHAR(100) NOT NULL DEFAULT '-',
    medium_teknik        VARCHAR(100) NULL,
    tahun_perolehan      SMALLINT     NULL,          -- SMALLINT (bukan YEAR) agar bisa tahun < 1901
    kategori_koleksi     ENUM('Lukisan','Patung','Fotografi','Seni Grafis','Instalasi','Lainnya') NOT NULL,
    ruang_pamer          VARCHAR(50)  NULL,
    deskripsi_kuratorial TEXT         NULL,
    gambar_cover         VARCHAR(255) NULL,
    tanggal_masuk        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_koleksi),
    UNIQUE KEY uq_nomor_inventaris (nomor_inventaris),
    INDEX idx_tahun_perolehan (tahun_perolehan),
    INDEX idx_kategori_koleksi (kategori_koleksi),
    INDEX idx_nama_seniman (nama_seniman)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel akun kurator (password disimpan sebagai hash)
CREATE TABLE IF NOT EXISTS kurator (
    id_kurator    INT          NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)  NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    nama_lengkap  VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_kurator),
    UNIQUE KEY uq_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun kurator: username admin | password artevia123
INSERT IGNORE INTO kurator (username, password_hash, nama_lengkap) VALUES
('admin', '$6$Art3viaSalt1234$aDuTuZfNbpbAUJ74hmWae2eEzfwZl5hIYIKFpwvQJUBo4QZIOyb64Y/NWfa362I78s2t4UPlQ7Yeorynzhims.', 'Kurator Galeri');

-- Data contoh (boleh dihapus lewat halaman Kelola Koleksi)
INSERT IGNORE INTO daftar_koleksi
 (nomor_inventaris, judul_koleksi, nama_seniman, medium_teknik, tahun_perolehan, kategori_koleksi, ruang_pamer, deskripsi_kuratorial, gambar_cover) VALUES
('ART-LKS-1889-001', 'The Starry Night', 'Vincent van Gogh', 'Cat minyak di atas kanvas', 1889, 'Lukisan', 'Galeri Utama',
 'Lanskap malam yang berpusar, dilukis dari ingatan dan imajinasi seniman saat berada di Saint-Rémy-de-Provence. Sapuan kuas yang dramatis menjadikannya ikon post-impresionisme.', 'cover_starry_night.jpg'),
('ART-INS-2026-002', 'Fragment of Intuition', 'Artmeru Collective', 'Resin dan cat akrilik', 2026, 'Instalasi', 'Ruang Pamer A',
 'Karya yang lahir dari pareidolia: kecenderungan manusia menemukan wajah di dalam bentuk-bentuk abstrak. Bagian dari pameran PAREIDOLIA : Fragment of Intuition.', 'cover_fragment_of_intuition.jpg'),
('ART-LKS-1503-003', 'Mona Lisa', 'Leonardo da Vinci', 'Cat minyak pada panel kayu poplar', 1503, 'Lukisan', 'Ruang Pamer B',
 'Potret setengah badan dengan teknik sfumato yang melembutkan transisi cahaya dan bayangan pada wajah.', NULL);
