<?php
// login.php : login Kurator Galeri (akun dibaca dari tabel kurator di database)
require __DIR__ . "/service/auth.php";
require __DIR__ . "/service/database.php";
require __DIR__ . "/model/kurator.php";

if (sudahLogin()) {
    header("Location: katalog.php");
    exit;
}

$pesan_error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $akun = cariKurator($koneksi, $username);
    if ($akun && password_verify($password, $akun["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["login"]    = true;
        $_SESSION["username"] = $akun["username"];
        $_SESSION["nama"]     = $akun["nama_lengkap"];
        header("Location: katalog.php");
        exit;
    }
    $pesan_error = "Username atau password salah.";
}

$judul_halaman = "Login Kurator Galeri";
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section" style="max-width:520px;">
    <h2>Login Kurator Galeri</h2>
    <?php if ($pesan_error !== ""): ?>
        <div class="alert-error"><?= htmlspecialchars($pesan_error) ?></div>
    <?php endif; ?>
    <form method="POST" action="login.php">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Masuk</button>
    </form>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>
