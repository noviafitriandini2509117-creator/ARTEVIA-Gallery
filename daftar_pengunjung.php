<?php
// daftar_pengunjung.php : pendaftaran akun PENGUNJUNG
require __DIR__ . "/service/auth_pengunjung.php";
require __DIR__ . "/service/database.php";
require __DIR__ . "/model/pengunjung.php";

if (pengunjungLogin()) {
    header("Location: index.php");
    exit;
}

$nama = $email = $hp = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama      = trim(strip_tags($_POST["nama"] ?? ""));
    $email     = strtolower(trim($_POST["email"] ?? ""));
    $hp        = trim($_POST["hp"] ?? "");
    $password  = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
        $errors[] = "Nama lengkap harus 3 sampai 100 karakter.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $errors[] = "Format email tidak valid.";
    }
    if ($hp !== "" && !preg_match("/^\+?[0-9]{8,15}$/", $hp)) {
        $errors[] = "Nomor HP harus 8 sampai 15 digit angka.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password minimal 6 karakter.";
    }
    if ($password !== $konfirmasi) {
        $errors[] = "Konfirmasi password tidak sama.";
    }

    if (count($errors) === 0) {
        $hasil = daftarPengunjung($koneksi, $nama, $email, $hp, password_hash($password, PASSWORD_DEFAULT));

        if (is_int($hasil)) {
            session_regenerate_id(true);
            $_SESSION["pengunjung"] = ["id" => $hasil, "nama" => $nama, "email" => $email, "hp" => $hp];
            $tujuan = $_SESSION["setelah_login"] ?? "index.php";
            unset($_SESSION["setelah_login"]);
            header("Location: " . (in_array($tujuan, ["formulir.php"], true) ? $tujuan : "index.php"));
            exit;
        }
        $errors[] = ($hasil === "duplikat")
            ? "Email ini sudah terdaftar. Silakan masuk."
            : "Pendaftaran gagal. Pastikan tabel pengunjung_artevia sudah dibuat (jalankan SQL-nya).";
    }
}

$judul_halaman = "Daftar Pengunjung";
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section" style="max-width:560px;">
    <h2>Daftar Akun Pengunjung</h2>

    <?php if (count($errors) > 0): ?>
        <div class="alert-error"><ul>
            <?php foreach ($errors as $er): ?><li><?= htmlspecialchars($er) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <form method="POST" action="daftar_pengunjung.php">
        <label for="nama">Nama Lengkap *</label>
        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>" required>

        <label for="email">Email *</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

        <label for="hp">Nomor HP (opsional)</label>
        <input type="tel" id="hp" name="hp" value="<?= htmlspecialchars($hp) ?>" placeholder="Contoh: 081234567890">

        <label for="password">Password * (minimal 6 karakter)</label>
        <input type="password" id="password" name="password" required>

        <label for="konfirmasi">Ulangi Password *</label>
        <input type="password" id="konfirmasi" name="konfirmasi" required>

        <button type="submit">Daftar</button>
    </form>

    <p style="margin-top:22px;">Sudah punya akun? <a href="login_pengunjung.php">Masuk</a></p>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>
