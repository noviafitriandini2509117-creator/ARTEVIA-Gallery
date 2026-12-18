<?php
// logout.php : mengakhiri sesi, kembali ke beranda
session_start();
$_SESSION = [];
session_destroy();
header("Location: index.php");
exit;
