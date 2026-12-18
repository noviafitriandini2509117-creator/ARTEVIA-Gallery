<?php
// service/auth_pengunjung.php : sesi dan penjaga halaman untuk PENGUNJUNG (terpisah dari login kurator)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function pengunjungLogin() {
    return isset($_SESSION["pengunjung"]) && is_array($_SESSION["pengunjung"]);
}

// Dipanggil di bagian ATAS halaman yang hanya boleh dibuka pengunjung yang sudah login
function wajibLoginPengunjung() {
    if (!pengunjungLogin()) {
        $_SESSION["setelah_login"] = basename($_SERVER["SCRIPT_NAME"]);   // kembali ke halaman ini setelah login
        $_SESSION["pesan_login"]   = "Silakan masuk atau daftar terlebih dahulu untuk membeli tiket.";
        header("Location: login_pengunjung.php");
        exit;
    }
}
