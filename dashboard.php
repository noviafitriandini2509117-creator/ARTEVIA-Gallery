<?php
// ============================================================
// Halaman transit admin (setelah login)
// Sesuaikan 4 baris konfigurasi di bawah dengan project-mu
// ============================================================
session_start();

$SESSION_KEY    = 'kurator';              // nama key session yang kamu set saat login berhasil
$HALAMAN_LOGIN  = 'login.php';            // halaman login
$HALAMAN_KOLEKSI = 'kelola_koleksi.php';  // halaman "Kelola Koleksi" yang sekarang
$HALAMAN_PAMERAN = 'kelola_pameran.php';  // halaman "Kelola Pameran"
$HALAMAN_LOGOUT  = 'logout.php';

if (empty($_SESSION[$SESSION_KEY])) {
    header('Location: ' . $HALAMAN_LOGIN);
    exit;
}

// Nama yang ditampilkan: pakai nama_lengkap jika ada di session, kalau tidak pakai "Kurator"
$nama = $_SESSION['nama_lengkap'] ?? (is_string($_SESSION[$SESSION_KEY]) ? $_SESSION[$SESSION_KEY] : 'Kurator');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Kurator | Artévia Gallery</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #ebe3d8;
    --paper: #f8f1e8;
    --paper-2: #eee5da;
    --ink: #2b2a25;
    --muted: #7a6f63;
    --line: #c9b59a;
    --rose: #e4c4bb;
    --rose-dark: #d4aea3;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    min-height: 100vh;
    background: var(--bg);
    font-family: 'Jost', sans-serif;
    color: var(--ink);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
  }
  .frame {
    width: 100%;
    max-width: 920px;
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 6px;
    box-shadow: 0 10px 40px rgba(60, 40, 20, .12);
  }
  .inner {
    border: 1px solid var(--line);
    border-radius: 6px;
    padding: 48px 44px 40px;
  }
  .eyebrow {
    font-size: 11px;
    letter-spacing: .22em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 10px;
  }
  h1 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 500;
    font-size: 42px;
    line-height: 1.1;
  }
  .rule { width: 56px; height: 1px; background: var(--ink); margin: 18px 0 14px; }
  .sub { color: var(--muted); font-weight: 300; font-size: 15px; max-width: 520px; line-height: 1.6; }

  .grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 22px;
    margin-top: 36px;
  }
  .card {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: inherit;
    background: var(--paper-2);
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 30px 28px 26px;
    transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
  }
  .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(60, 40, 20, .14);
    border-color: var(--rose-dark);
  }
  .icon {
    width: 48px; height: 48px;
    border-radius: 50%;
    background: var(--rose);
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 20px;
  }
  .icon svg { width: 22px; height: 22px; stroke: var(--ink); fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }
  .card h2 {
    font-family: 'Cormorant Garamond', serif;
    font-weight: 500;
    font-size: 28px;
    margin-bottom: 8px;
  }
  .card p { color: var(--muted); font-weight: 300; font-size: 14.5px; line-height: 1.6; flex: 1; }
  .go {
    margin-top: 22px;
    font-size: 11px;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: var(--ink);
    display: inline-flex; align-items: center; gap: 8px;
  }
  .card:hover .go span { transform: translateX(4px); }
  .go span { transition: transform .2s ease; }

  .footer {
    margin-top: 32px;
    padding-top: 20px;
    border-top: 1px solid var(--line);
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    color: var(--muted);
  }
  .logout {
    text-decoration: none;
    color: var(--ink);
    font-size: 11px;
    letter-spacing: .2em;
    text-transform: uppercase;
    padding: 9px 20px;
    border: 1px solid var(--line);
    border-radius: 999px;
    transition: background .2s;
  }
  .logout:hover { background: var(--rose); }

  @media (max-width: 680px) {
    .inner { padding: 32px 22px 28px; }
    h1 { font-size: 34px; }
    .grid { grid-template-columns: 1fr; }
    .footer { flex-direction: column; gap: 14px; align-items: flex-start; }
  }
</style>
</head>
<body>
  <main class="frame">
    <div class="inner">
      <div class="eyebrow">Artévia Gallery</div>
      <h1>Selamat datang, <?= htmlspecialchars($nama) ?></h1>
      <div class="rule"></div>
      <p class="sub">Pilih bagian yang ingin kamu kelola hari ini.</p>

      <div class="grid">
        <a class="card" href="<?= htmlspecialchars($HALAMAN_KOLEKSI) ?>">
          <div class="icon">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.8"/><path d="M21 16l-5-5-8 9"/></svg>
          </div>
          <h2>Kelola Koleksi</h2>
          <p>Tambah karya baru, serta lihat, cari, ubah, atau hapus koleksi yang sudah ada.</p>
          <span class="go">Buka <span>&rarr;</span></span>
        </a>

        <a class="card" href="<?= htmlspecialchars($HALAMAN_PAMERAN) ?>">
          <div class="icon">
            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
          </div>
          <h2>Kelola Pameran</h2>
          <p>Atur jadwal, kuota, dan informasi pameran yang sedang maupun akan berlangsung.</p>
          <span class="go">Buka <span>&rarr;</span></span>
        </a>
      </div>

      <div class="footer">
        <span>Masuk sebagai kurator</span>
        <a class="logout" href="<?= htmlspecialchars($HALAMAN_LOGOUT) ?>">Keluar</a>
      </div>
    </div>
  </main>
</body>
</html>