<?php
// tambah_pameran.php : CREATE - menambah pameran baru
require __DIR__ . "/service/auth.php";
wajibLogin();
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/pameran.php";

$d = ["tema" => "", "deskripsi" => "", "mulai" => "", "selesai" => "", "kuota" => "", "terjual" => "0"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $d = ambilInputPameran();
    validasiPameran($d, $errors);
    $gambar = validasiGambar($_FILES["gambar"] ?? null, $errors, "pameran_");

    if (count($errors) === 0 && $gambar !== null && !simpanGambar($gambar)) {
        $errors[] = "Gambar gagal disimpan ke folder uploads.";
    }

    if (count($errors) === 0) {
        $nama_gambar = $gambar["nama"] ?? null;
        $hasil = tambahPameran($koneksi, $d, $nama_gambar);

        if ($hasil === "ok") {
            $_SESSION["pesan"] = "Pameran \"" . $d["tema"] . "\" berhasil ditambahkan.";
            header("Location: kelola_pameran.php");
            exit;
        }
        hapusFileGambar($nama_gambar);
        $errors[] = ($hasil === "duplikat")
            ? "Sudah ada pameran dengan tema yang sama. Gunakan tema lain."
            : "Data gagal disimpan. Pastikan tabel pameran sudah dibuat (jalankan SQL-nya).";
    }
}

$judul_halaman = "Tambah Pameran";
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section">
    <h2>Tambah Pameran Baru</h2>
    <?php if (count($errors) > 0): ?>
        <div class="alert-error"><ul>
            <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <?php
    $aksi_url     = "tambah_pameran.php";
    $label_tombol = "Simpan Pameran";
    include __DIR__ . "/layout/form_pameran.php";
    ?>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>
