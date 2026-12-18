<?php
// hapus_koleksi.php : DELETE - hapus satu koleksi (hanya lewat POST)
require __DIR__ . "/service/auth.php";
wajibLogin();
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/koleksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: katalog.php");
    exit;
}

$id = (int)($_POST["id_koleksi"] ?? 0);
if ($id > 0) {
    $gambar = ambilGambarKoleksi($koneksi, $id);
    if (hapusKoleksi($koneksi, $id)) {
        hapusFileGambar($gambar);
        $_SESSION["pesan"] = "Koleksi berhasil dihapus.";
    } else {
        $_SESSION["pesan"] = "Koleksi tidak ditemukan atau gagal dihapus.";
    }
}
header("Location: katalog.php");
exit;
