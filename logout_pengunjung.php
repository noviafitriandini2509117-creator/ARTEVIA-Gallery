<?php
// logout_pengunjung.php : keluar dari akun pengunjung (login kurator tidak ikut terhapus)
require __DIR__ . "/service/auth_pengunjung.php";
unset($_SESSION["pengunjung"]);
header("Location: index.php");
exit;
