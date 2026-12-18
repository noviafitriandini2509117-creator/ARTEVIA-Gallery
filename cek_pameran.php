<?php
// cek_pameran.php : SEMENTARA, untuk mencari penyebab gagal simpan. Hapus setelah selesai.
require __DIR__ . "/service/database.php";

echo "<b>Database yang dipakai website:</b> " . htmlspecialchars($db_name) . "<br><br>";

$r = mysqli_query($koneksi, "SHOW COLUMNS FROM pameran");
if (!$r) {
    die("<b>Tabel pameran TIDAK bisa dibaca:</b> " . htmlspecialchars(mysqli_error($koneksi)));
}

echo "<b>Kolom tabel pameran saat ini:</b><br>";
while ($c = mysqli_fetch_assoc($r)) {
    echo "- " . htmlspecialchars($c["Field"]) . " (" . htmlspecialchars($c["Type"]) . ")<br>";
}

echo "<br><b>Tes simpan:</b> ";
$ok = mysqli_query($koneksi,
    "INSERT INTO pameran (tema, deskripsi, tanggal_mulai, tanggal_selesai, kuota, terjual, gambar)
     VALUES ('TES CEK', 'deskripsi tes', '2026-12-05', '2026-12-25', 100, 0, NULL)");

if ($ok) {
    echo "BERHASIL (tabel dan kolom sudah cocok)";
    mysqli_query($koneksi, "DELETE FROM pameran WHERE tema = 'TES CEK'");
} else {
    echo "<span style='color:red'>GAGAL: " . htmlspecialchars(mysqli_error($koneksi)) . "</span>";
}