<?php
// layout/header.php : kepala halaman + navigasi (dipakai semua halaman)
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($judul_halaman)) { $judul_halaman = "Artévia GALLERY"; }
$sudah_login = isset($_SESSION["login"]) && $_SESSION["login"] === true;
$halaman_ini = basename($_SERVER["SCRIPT_NAME"]);

// Menandai menu yang sedang dibuka
function menuAktif($file, $halaman_ini) {
    return ($file === $halaman_ini) ? ' class="aktif"' : "";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul_halaman) ?> | Artévia GALLERY</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1><a href="index.php">Artévia GALLERY</a></h1>
<form class="nav-cari" action="cari.php" method="GET" autocomplete="off">            
    <input type="search" name="q" id="navCari" placeholder="Cari koleksi..." aria-label="Cari koleksi">
            <div id="navSaran" class="nav-saran"></div>
    </form>
    <nav>
        <a href="index.php"<?= menuAktif("index.php", $halaman_ini) ?>>BERANDA</a>
        <a href="koleksi.php"<?= menuAktif("koleksi.php", $halaman_ini) ?>>KOLEKSI</a>
        <a href="seniman.php"<?= menuAktif("seniman.php", $halaman_ini) ?>>SENIMAN</a>
        <a href="pameran.php"<?= menuAktif("pameran.php", $halaman_ini) ?>>PAMERAN</a>
        <?php $pengunjung_login = $_SESSION["pengunjung"] ?? null; ?>
<?php if ($pengunjung_login): ?>
    <a href="logout_pengunjung.php">LOGOUT</a>
<?php elseif (empty($sudah_login)): ?>
    <a href="login_pengunjung.php">LOGIN</a>
<?php endif; ?>
        <?php if ($sudah_login): ?>
            <a href="logout.php">KURATOR</a>
        <?php else: ?>
            <a href="login.php"<?= menuAktif("login.php", $halaman_ini) ?>>KURATOR</a>
        <?php endif; ?>
        
    </nav>
</header>
<?php if (empty($halaman_penuh)): ?>
<main>
<?php endif; ?>
