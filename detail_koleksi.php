<?php
// detail_koleksi.php : detail satu karya + seluruh metadata dari database
require __DIR__ . "/service/auth.php";
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/koleksi.php";

$id = (int)($_GET["id"] ?? 0);
$k  = ambilSatuKoleksi($koneksi, $id);
if (!$k) {
    header("Location: koleksi.php");
    exit;
}

$judul_halaman = $k["judul_koleksi"];
include __DIR__ . "/layout/header.php";
?>
<div class="detail-container">
    <h2><?= e($k["judul_koleksi"]) ?></h2>
</div>

<div class="detail-feature">
    <?= tampilGambar($k["gambar_cover"], $k["judul_koleksi"], "detail-img") ?>
    <div class="detail-info">
        <table class="info-table">
            <tr><th>No. Inventaris</th><td><?= e($k["nomor_inventaris"]) ?></td></tr>
            <tr><th>Seniman</th><td><a href="detail_seniman.php?nama=<?= urlencode($k["nama_seniman"]) ?>"><?= e($k["nama_seniman"]) ?></a></td></tr>
            <tr><th>Tahun</th><td><?= $k["tahun_perolehan"] !== null ? e($k["tahun_perolehan"]) : "-" ?></td></tr>
            <tr><th>Kategori</th><td><?= e($k["kategori_koleksi"]) ?></td></tr>
            <tr><th>Tercatat</th><td><?= e(date("d M Y", strtotime($k["tanggal_masuk"]))) ?></td></tr>
        </table>
        <a href="koleksi.php" class="button button-ghost">&larr; Kembali ke Koleksi</a>
        <?php if (sudahLogin()): ?>
            <a href="edit_koleksi.php?id=<?= (int)$k["id_koleksi"] ?>" class="button">Edit Karya</a>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($k["deskripsi_kuratorial"])): ?>
<div class="detail-info">
    <h3>Deskripsi Kuratorial</h3>
    <p><?= nl2br(e($k["deskripsi_kuratorial"])) ?></p>
</div>
<?php endif; ?>
<?php include __DIR__ . "/layout/footer.php"; ?>
