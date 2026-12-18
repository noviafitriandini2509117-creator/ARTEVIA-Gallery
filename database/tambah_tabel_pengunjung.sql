-- Jalankan di phpMyAdmin: pilih database dbartevia_gallery > tab SQL > tempel > Go
-- (nama tabel dibuat unik "pengunjung_artevia" agar tidak bentrok dengan tabel dari tugas lain)
CREATE TABLE IF NOT EXISTS pengunjung_artevia (
    id_pengunjung  INT          NOT NULL AUTO_INCREMENT,
    nama_lengkap   VARCHAR(100) NOT NULL,
    email          VARCHAR(120) NOT NULL,
    no_hp          VARCHAR(20)  NULL,
    password_hash  VARCHAR(255) NOT NULL,
    tanggal_daftar TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pengunjung),
    UNIQUE KEY uq_email_pengunjung (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
