<?php
// index.php : BERANDA - hero, pameran saat ini, koleksi terbaru (database), seniman (database)
require __DIR__ . "/service/auth.php";
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/koleksi.php";
include __DIR__ . "/data_pameran.php";


/* Pameran yang sedang berlangsung; jika tidak ada, ambil yang akan datang */
$hari_ini      = date("Y-m-d");
$pameran_aktif = null;
$status_aktif  = "";
foreach ($daftar_pameran as $item) {
    if ($hari_ini >= $item["mulai"] && $hari_ini <= $item["selesai"]) {
        $pameran_aktif = $item;
        $status_aktif  = "Sedang berlangsung";
        break;
    }
}
if ($pameran_aktif === null) {
    foreach ($daftar_pameran as $item) {
        if ($item["mulai"] > $hari_ini) {
            $pameran_aktif = $item;
            $status_aktif  = "Akan datang";
            break;
        }
    }
}
$sisa_aktif = $pameran_aktif !== null ? $pameran_aktif["kuota"] - $pameran_aktif["terjual"] : 0;


$terbaru = ambilTerbaru($koneksi, 8);
$seniman = ambilDaftarSeniman($koneksi, 8);

$judul_halaman = "Beranda";
$halaman_penuh = true;
include __DIR__ . "/layout/header.php";
?>
<section class="hero">
    <video autoplay muted loop playsinline>
        <source src="assets/video/TheSwing.mp4">
    </video>
    <div class="hero-content">
        <h2>Welcome to Artévia GALLERY</h2>
        <p>Discover Art, History, and Culture</p>
    </div>
</section>

<!-- PAMERAN SAAT INI -->
<?php
/* ---------- Siapkan data pameran untuk carousel ---------- */
$tampilkan_berakhir = true;      // ubah ke false untuk menyembunyikan pameran yang sudah berakhir

$daftar_tampil = [];
foreach ($daftar_pameran as $p) {
    if ($hari_ini >= $p["mulai"] && $hari_ini <= $p["selesai"]) { $p["st"] = "berlangsung"; }
    elseif ($p["mulai"] > $hari_ini)                            { $p["st"] = "akan"; }
    else                                                        { $p["st"] = "berakhir"; }

    if ($p["st"] === "berakhir" && !$tampilkan_berakhir) { continue; }
    $daftar_tampil[] = $p;
}
usort($daftar_tampil, function ($a, $b) { return strcmp($a["mulai"], $b["mulai"]); });   // urut tanggal

/* Kartu yang di tengah: sedang berlangsung, kalau tidak ada maka akan datang terdekat */
$indeks_pusat = null;
foreach ($daftar_tampil as $i => $p) {
    if ($p["st"] === "berlangsung") { $indeks_pusat = $i; break; }
}
if ($indeks_pusat === null) {
    foreach ($daftar_tampil as $i => $p) {
        if ($p["st"] === "akan") { $indeks_pusat = $i; break; }
    }
}
if ($indeks_pusat === null) { $indeks_pusat = max(0, count($daftar_tampil) - 1); }

$label_status = ["berlangsung" => "Sedang Berlangsung", "akan" => "Akan Datang", "berakhir" => "Berakhir"];
?>
<!-- ================================= PAMERAN ================================== -->
<section class="exhibition-section carousel-section">
    <h2><a href="pameran.php">Pameran</a></h2>
    <div class="carousel-track" data-carousel>
        <?php foreach ($daftar_tampil as $i => $p): ?>
            <?php $sisa = $p["kuota"] - $p["terjual"]; ?>
            <article class="exhibition-card <?= e($p["st"]) ?>"<?= $i === $indeks_pusat ? " data-awal" : "" ?>>
                <img src="<?= e($p["gambar"]) ?>" alt="<?= e($p["tema"]) ?>">
                <span class="status-pameran status-<?= e($p["st"]) ?>"><?= e($label_status[$p["st"]]) ?></span>
                <h3><?= e($p["tema"]) ?></h3>
                <p class="meta-kartu"><?= e($p["tanggal"]) ?><br>Sisa kuota: <?= (int)$sisa ?></p>
                <?php if ($p["st"] !== "berakhir" && $sisa > 0): ?>
                    <a href="formulir.php" class="button">Beli Tiket</a>
                <?php else: ?>
                    <span class="button"><?= $p["st"] === "berakhir" ? "Berakhir" : "Sold Out" ?></span>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<hr>

<!-- ================================= KOLEKSI TERBARU ================================== -->
<section class="collection-section carousel-section">
    <h2><a href="koleksi.php">Koleksi Terbaru</a></h2>
    <?php if ($terbaru && mysqli_num_rows($terbaru) > 0): ?>
    <div class="carousel-track" data-carousel>
        <?php while ($k = mysqli_fetch_assoc($terbaru)): ?>
        <article class="collection-card">
            <?= tampilGambar($k["gambar_cover"], $k["judul_koleksi"]) ?>
            <h3><?= e($k["judul_koleksi"]) ?></h3>
            <p><?= e($k["nama_seniman"]) ?><?= $k["tahun_perolehan"] !== null ? " · " . e($k["tahun_perolehan"]) : "" ?></p>
            <a href="detail_koleksi.php?id=<?= (int)$k["id_koleksi"] ?>" class="button">Lihat Detail</a>
        </article>
        <?php endwhile; ?>
    </div>
    <p class="lihat-semua"><a href="koleksi.php" class="button button-ghost">Lihat Semua Koleksi</a></p>
    <?php else: ?>
        <p style="text-align:center;">Belum ada koleksi.</p>
    <?php endif; ?>
</section>


<!-- SENIMAN (dari database) -->
<?php if ($seniman && mysqli_num_rows($seniman) > 0): ?>
<section class="artists-section carousel-section">
    <h2><a href="seniman.php">Seniman</a></h2>
    <div class="carousel-track" data-carousel>
        <?php while ($s = mysqli_fetch_assoc($seniman)): ?>
        <article class="artist-card">
            <?= tampilGambar($s["gambar"], $s["nama_seniman"]) ?>
            <h3><?= e($s["nama_seniman"]) ?></h3>
            <p><?= (int)$s["jumlah"] ?> karya dalam koleksi Artévia.</p>
            <a href="detail_seniman.php?nama=<?= urlencode($s["nama_seniman"]) ?>" class="button">Lihat Profil</a>        </article>
        <?php endwhile; ?>
    </div>
    <p class="lihat-semua"><a href="seniman.php" class="button button-ghost">Lihat Semua Seniman</a></p>
</section>
<?php endif; ?>

<!-- ================================= FILMS ================================== -->
<section class="films">
    <video autoplay muted loop playsinline>
        <source src="assets/video/StarryNight.mp4" type="video/mp4">
        <source src="assets/video/StarryNight.mov">
    </video>
</section>

<?php include __DIR__ . "/layout/footer.php"; ?>
 

