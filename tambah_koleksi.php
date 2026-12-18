<?php
require __DIR__ . "/service/auth.php";
wajibLogin();
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/koleksi.php";

$d = ["nomor" => "", "judul" => "", "seniman" => "", "medium" => "", "tahun" => "",
      "kategori" => "", "ruang" => "", "deskripsi" => ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $d = ambilInputKoleksi();
    validasiKoleksi($d, $errors);
    $gambar = validasiGambar($_FILES["gambar_cover"] ?? null, $errors);
    $foto   = validasiGambar($_FILES["foto_seniman"] ?? null, $errors, "seniman_");

    if (count($errors) === 0 && $gambar !== null && !simpanGambar($gambar)) {
        $errors[] = "Gambar gagal disimpan ke folder uploads.";
    }
    if (count($errors) === 0 && $foto !== null && !simpanGambar($foto)) {
        $errors[] = "Foto seniman gagal disimpan ke folder uploads.";
    }

    if (count($errors) === 0) {
        $nama_gambar = $gambar["nama"] ?? null;
        $hasil = tambahKoleksi($koneksi, $d, $nama_gambar);

        if ($hasil === "ok") {
            if ($foto !== null) { simpanFotoSeniman($koneksi, $d["seniman"], $foto["nama"]); }
            $_SESSION["pesan"] = "Koleksi \"" . $d["judul"] . "\" berhasil ditambahkan.";
            header("Location: katalog.php");
            exit;
        }
        hapusFileGambar($nama_gambar);
        if ($foto !== null) { hapusFileGambar($foto["nama"]); }
        $errors[] = ($hasil === "duplikat")
            ? "Nomor inventaris sudah dipakai koleksi lain."
            : "Data gagal disimpan.";
    }
}

$judul_halaman = "Tambah Koleksi";
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section">
    <h2>Tambah Koleksi Baru</h2>
    <?php if (count($errors) > 0): ?>
        <div class="alert-error"><ul>
            <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <?php
    $aksi_url     = "tambah_koleksi.php";
    $label_tombol = "Simpan Koleksi";
    include __DIR__ . "/layout/form_koleksi.php";
    ?>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>
