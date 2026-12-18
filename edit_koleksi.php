<?php
require __DIR__ . "/service/auth.php";
wajibLogin();
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/koleksi.php";

$id   = (int)($_GET["id"] ?? $_POST["id_koleksi"] ?? 0);
$data = ambilSatuKoleksi($koneksi, $id);

if (!$data) {
    $_SESSION["pesan"] = "Data koleksi tidak ditemukan.";
    header("Location: katalog.php");
    exit;
}

$d = [
    "nomor"     => $data["nomor_inventaris"],
    "judul"     => $data["judul_koleksi"],
    "seniman"   => $data["nama_seniman"],
    "medium"    => (string)$data["medium_teknik"],
    "tahun"     => (string)$data["tahun_perolehan"],
    "kategori"  => $data["kategori_koleksi"],
    "ruang"     => (string)$data["ruang_pamer"],
    "deskripsi" => (string)$data["deskripsi_kuratorial"],
];
$gambar_lama       = (string)$data["gambar_cover"];
$foto_seniman_lama = (string)ambilFotoSeniman($koneksi, $data["nama_seniman"]);
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $d = ambilInputKoleksi();
    validasiKoleksi($d, $errors);
    $gambar_baru = validasiGambar($_FILES["gambar_cover"] ?? null, $errors);
    $foto_baru   = validasiGambar($_FILES["foto_seniman"] ?? null, $errors, "seniman_");

    if (count($errors) === 0 && $gambar_baru !== null && !simpanGambar($gambar_baru)) {
        $errors[] = "Gambar gagal disimpan ke folder uploads.";
    }
    if (count($errors) === 0 && $foto_baru !== null && !simpanGambar($foto_baru)) {
        $errors[] = "Foto seniman gagal disimpan ke folder uploads.";
    }

    if (count($errors) === 0) {
        $nama_baru = $gambar_baru["nama"] ?? null;
        $hasil = ubahKoleksi($koneksi, $id, $d, $nama_baru);

        if ($hasil === "ok") {
            if ($nama_baru !== null) { hapusFileGambar($gambar_lama); }
            if ($foto_baru !== null) { simpanFotoSeniman($koneksi, $d["seniman"], $foto_baru["nama"]); }
            $_SESSION["pesan"] = "Koleksi \"" . $d["judul"] . "\" berhasil diperbarui.";
            header("Location: katalog.php");
            exit;
        }
        hapusFileGambar($nama_baru);
        if ($foto_baru !== null) { hapusFileGambar($foto_baru["nama"]); }
        $errors[] = ($hasil === "duplikat")
            ? "Nomor inventaris sudah dipakai koleksi lain."
            : "Data gagal diperbarui.";
    }
}

$judul_halaman = "Edit Koleksi";
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section">
    <h2>Edit Koleksi</h2>
    <?php if (count($errors) > 0): ?>
        <div class="alert-error"><ul>
            <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <?php
    $aksi_url     = "edit_koleksi.php";
    $label_tombol = "Simpan Perubahan";
    $id_edit      = $id;
    include __DIR__ . "/layout/form_koleksi.php";
    ?>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>
