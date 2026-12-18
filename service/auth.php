<?php
// service/auth.php : sesi dan pengamanan halaman kurator
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function sudahLogin() {
    return isset($_SESSION["login"]) && $_SESSION["login"] === true;
}

// Halaman yang memanggil fungsi ini hanya bisa dibuka setelah login
function wajibLogin() {
    if (!sudahLogin()) {
        header("Location: login.php");
        exit;
    }
}
