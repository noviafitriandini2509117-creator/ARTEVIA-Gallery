<?php
// detail_seniman.php : halaman detail satu seniman (foto profil + ringkasan + semua karyanya)
require __DIR__ . "/service/auth.php";
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";

$nama = trim(strip_tags($_GET["nama"] ?? ""));
if ($nama === "") {
    header("Location: seniman.php");
    exit;
}

/* ---------- Karya milik seniman ---------- */
$karya = [];
$stmt  = mysqli_prepare($koneksi,
    "SELECT id_koleksi, judul_koleksi, nama_seniman, tahun_perolehan, kategori_koleksi,
            medium_teknik, ruang_pamer, gambar_cover
     FROM daftar_koleksi
     WHERE nama_seniman = ?
     ORDER BY tahun_perolehan IS NULL, tahun_perolehan DESC, id_koleksi DESC");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $nama);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($res) { $karya = mysqli_fetch_all($res, MYSQLI_ASSOC); }
    mysqli_stmt_close($stmt);
}
if (count($karya) === 0) {                      // seniman tidak ditemukan
    header("Location: seniman.php");
    exit;
}
$nama = $karya[0]["nama_seniman"];              // pakai penulisan nama sesuai database

/* ---------- Foto profil (tabel profil_seniman) ---------- */
$foto = null;
$stmt = mysqli_prepare($koneksi, "SELECT foto_profil FROM profil_seniman WHERE nama_seniman = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $nama);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $foto);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}

/* ---------- Ringkasan ---------- */
$jumlah   = count($karya);
$tahun    = array_filter(array_column($karya, "tahun_perolehan"), function ($t) { return $t !== null; });
$periode  = count($tahun) ? (min($tahun) == max($tahun) ? min($tahun) : min($tahun) . " - " . max($tahun)) : "-";
$kategori = array_unique(array_column($karya, "kategori_koleksi"));
$medium   = array_unique(array_filter(array_column($karya, "medium_teknik")));

$judul_halaman = $nama;
$halaman_penuh = true;
include __DIR__ . "/layout/header.php";
?>

<!-- ================= PROFIL SENIMAN ================= -->
<section class="collection-section" style="padding-bottom:0;">
    <h2><?= e($nama) ?></h2>

    <div class="detail-feature">
        <?= tampilGambar($foto, $nama, "detail-img") ?>

        <div class="detail-info">
            <table class="info-table">
                <tr><th>Nama</th><td><?= e($nama) ?></td></tr>
                <tr><th>Jumlah Karya</th><td><?= $jumlah ?> karya dalam koleksi Artévia</td></tr>
                <tr><th>Periode Karya</th><td><?= e($periode) ?></td></tr>
                <tr><th>Kategori</th><td><?= e(implode(", ", $kategori)) ?></td></tr>
                <?php if (count($medium) > 0): ?>
                    <tr><th>Medium</th><td><?= e(implode(", ", $medium)) ?></td></tr>
                <?php endif; ?>
            </table>
            <a href="seniman.php" class="button button-ghost">&larr; Semua Seniman</a>
        </div>
    </div>
</section>
<hr>

<!-- ================= KARYA SENIMAN ================= -->
<section class="collection-section">
    <h2>Karya <?= e($nama) ?> (<?= $jumlah ?>)</h2>
    <div class="collection-container">
        <?php foreach ($karya as $k): ?>
        <article class="collection-card">
            <?= tampilGambar($k["gambar_cover"], $k["judul_koleksi"]) ?>
            <h3><?= e($k["judul_koleksi"]) ?></h3>
            <p class="meta-kartu">
                <?= e($k["kategori_koleksi"]) ?><?= $k["tahun_perolehan"] !== null ? " · " . e($k["tahun_perolehan"]) : "" ?>
                <?= $k["ruang_pamer"] ? "<br>" . e($k["ruang_pamer"]) : "" ?>
            </p>
            <a href="detail_koleksi.php?id=<?= (int)$k["id_koleksi"] ?>" class="button">Lihat Detail</a>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . "/layout/footer.php"; ?>