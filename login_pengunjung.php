<?php
// login_pengunjung.php : login PENGUNJUNG (syarat untuk membeli tiket)
require __DIR__ . "/service/auth_pengunjung.php";
require __DIR__ . "/service/database.php";
require __DIR__ . "/model/pengunjung.php";

// halaman tujuan setelah login (hanya halaman yang diizinkan)
function tujuanSetelahLogin() {
    $tujuan = $_SESSION["setelah_login"] ?? "index.php";
    return in_array($tujuan, ["formulir.php"], true) ? $tujuan : "index.php";
}

if (pengunjungLogin()) {
    header("Location: " . tujuanSetelahLogin());
    exit;
}

$pesan_info  = $_SESSION["pesan_login"] ?? "";
unset($_SESSION["pesan_login"]);
$pesan_error = "";
$email       = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    $akun = cariPengunjung($koneksi, $email);
    if ($akun && password_verify($password, $akun["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["pengunjung"] = [
            "id"    => (int)$akun["id_pengunjung"],
            "nama"  => $akun["nama_lengkap"],
            "email" => $akun["email"],
            "hp"    => (string)$akun["no_hp"],
        ];
        $tujuan = tujuanSetelahLogin();
        unset($_SESSION["setelah_login"]);
        header("Location: " . $tujuan);
        exit;
    }
    $pesan_error = "Email atau password salah.";
}

$judul_halaman = "Masuk Pengunjung";
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section" style="max-width:520px;">
    <h2>Masuk untuk Membeli Tiket</h2>

    <?php if ($pesan_info !== ""): ?>
        <div class="alert-sukses" style="border-left-color:var(--emas);background:#f5eddc;border-color:#e4d3ac;color:#5b4a28;">
            <?= htmlspecialchars($pesan_info) ?></div>
    <?php endif; ?>
    <?php if ($pesan_error !== ""): ?>
        <div class="alert-error"><?= htmlspecialchars($pesan_error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login_pengunjung.php">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Masuk</button>
    </form>

    <p style="margin-top:22px;">Belum punya akun? <a href="daftar_pengunjung.php">Daftar sekarang</a></p>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>
