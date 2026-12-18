<?php
// hapus_pameran.php : DELETE - menghapus satu pameran (hanya lewat POST)
require __DIR__ . "/service/auth.php";
wajibLogin();
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/pameran.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: kelola_pameran.php");
    exit;
}

$id = (int)($_POST["id_pameran"] ?? 0);
if ($id > 0) {
    $gambar = ambilGambarPameran($koneksi, $id);
    if (hapusPameran($koneksi, $id)) {
        hapusFileGambar($gambar);
        $_SESSION["pesan"] = "Pameran berhasil dihapus.";
    } else {
        $_SESSION["pesan"] = "Pameran tidak ditemukan atau gagal dihapus.";
    }
}
header("Location: kelola_pameran.php");
exit;
