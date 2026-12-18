<?php
// service/database.php : koneksi basis data terpusat (dipakai SEMUA halaman)
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "dbartevia_gallery";

mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$koneksi) {
    die("Koneksi basis data gagal: " . mysqli_connect_error() .
        "<br>Pastikan MySQL menyala dan file database/artevia.sql sudah diimpor di phpMyAdmin.");
}
mysqli_set_charset($koneksi, "utf8mb4");
