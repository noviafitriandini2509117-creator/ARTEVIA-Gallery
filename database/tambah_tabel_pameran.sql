-- Jalankan di phpMyAdmin: pilih database dbartevia_gallery > tab SQL > tempel > Go
CREATE TABLE IF NOT EXISTS pameran_artevia (
    id_pameran      INT          NOT NULL AUTO_INCREMENT,
    tema            VARCHAR(150) NOT NULL,
    deskripsi       TEXT         NULL,
    tanggal_mulai   DATE         NOT NULL,
    tanggal_selesai DATE         NOT NULL,
    kuota           INT          NOT NULL DEFAULT 0,
    terjual         INT          NOT NULL DEFAULT 0,
    gambar          VARCHAR(255) NULL,
    tanggal_dibuat  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pameran),
    UNIQUE KEY uq_tema_pameran (tema),
    INDEX idx_mulai (tanggal_mulai)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal (4 pameran yang sebelumnya ada di data_pameran.php)
INSERT IGNORE INTO pameran_artevia (tema, deskripsi, tanggal_mulai, tanggal_selesai, kuota, terjual, gambar) VALUES
('PAREIDOLIA : Fragment of Intuition', 'a collaborative art exhibition hosted by Artmeru in Malang in partnership with Surabaya’s Vinautism Art Gallery.', '2026-11-20', '2026-11-30', 100, 85, NULL),
('Exhibition One',   'Information about upcoming exhibitions at Artévia Gallery.',      '2026-12-15', '2026-12-28', 120, 20, NULL),
('Exhibition Two',   'Explore our featured exhibition and discover new artworks.',      '2027-01-10', '2027-01-24',  80, 77, NULL),
('Exhibition Three', 'Discover cultural stories through our latest exhibition.',        '2027-02-07', '2027-02-21',  90, 10, NULL);
