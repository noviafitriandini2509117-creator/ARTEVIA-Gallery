<?php
// edit_pameran.php : UPDATE - mengubah data pameran
require __DIR__ . "/service/auth.php";
wajibLogin();
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/pameran.php";

$id   = (int)($_GET["id"] ?? $_POST["id_pameran"] ?? 0);
$data = ambilSatuPameran($koneksi, $id);

if (!$data) {
    $_SESSION["pesan"] = "Data pameran tidak ditemukan.";
    header("Location: kelola_pameran.php");
    exit;
}

$d = [
    "tema"      => $data["tema"],
    "deskripsi" => (string)$data["deskripsi"],
    "mulai"     => $data["tanggal_mulai"],
    "selesai"   => $data["tanggal_selesai"],
    "kuota"     => (string)$data["kuota"],
    "terjual"   => (string)$data["terjual"],
];
$gambar_lama = (string)$data["gambar"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $d = ambilInputPameran();
    validasiPameran($d, $errors);
    $gambar_baru = validasiGambar($_FILES["gambar"] ?? null, $errors, "pameran_");

    if (count($errors) === 0 && $gambar_baru !== null && !simpanGambar($gambar_baru)) {
        $errors[] = "Gambar gagal disimpan ke folder uploads.";
    }

    if (count($errors) === 0) {
        $nama_baru = $gambar_baru["nama"] ?? null;
        $hasil = ubahPameran($koneksi, $id, $d, $nama_baru);

        if ($hasil === "ok") {
            if ($nama_baru !== null) { hapusFileGambar($gambar_lama); }
            $_SESSION["pesan"] = "Pameran \"" . $d["tema"] . "\" berhasil diperbarui.";
            header("Location: kelola_pameran.php");
            exit;
        }
        hapusFileGambar($nama_baru);
        $errors[] = ($hasil === "duplikat")
            ? "Sudah ada pameran dengan tema yang sama. Gunakan tema lain."
            : "Data gagal diperbarui.";
    }
}

$judul_halaman = "Edit Pameran";
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section">
    <h2>Edit Pameran</h2>
    <?php if (count($errors) > 0): ?>
        <div class="alert-error"><ul>
            <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <?php
    $aksi_url     = "edit_pameran.php";
    $label_tombol = "Simpan Perubahan";
    $id_edit      = $id;
    include __DIR__ . "/layout/form_pameran.php";
    ?>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>
