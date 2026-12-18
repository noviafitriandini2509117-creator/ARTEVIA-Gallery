<?php
// cari.php : hasil pencarian dari database
// Ada seniman cocok  -> Seniman, Karya seniman, Koleksi lain, Pameran
// Tidak ada seniman  -> Pameran, Koleksi, Seniman
require __DIR__ . "/service/auth.php";
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/koleksi.php";
require __DIR__ . "/model/pencarian.php";

function gambarPameranCari($nama) {
    return ($nama && is_file(__DIR__ . "/uploads/" . basename($nama)))
        ? "uploads/" . $nama
        : "assets/img/gambar_1.jpg";
}

/* ---------- Fungsi penampil tiap bagian ---------- */
function seksiSeniman($daftar) { ?>
<section class="artists-section">
    <h2>Seniman (<?= count($daftar) ?>)</h2>
    <div class="artists-container">
        <?php foreach ($daftar as $s): ?>
            <article class="artist-card">
                <?= tampilGambar($s["gambar"], $s["nama_seniman"]) ?>
                <h3><?= e($s["nama_seniman"]) ?></h3>
                <p><?= (int)$s["jumlah"] ?> karya dalam koleksi Artévia.</p>
                <a href="detail_seniman.php?nama=<?= urlencode($s["nama_seniman"]) ?>" class="button">Lihat Profil</a>
                <a href="koleksi.php?q=<?= urlencode($s["nama_seniman"]) ?>" class="button">Lihat Semua Karya</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php }

function seksiSenimanBlok($seniman, $karya_seniman) { ?>
<section class="artists-section">
    <h2>Seniman (<?= count($seniman) ?>)</h2>
    <?php foreach ($seniman as $s): ?>
        <?php $karya = $karya_seniman[$s["nama_seniman"]] ?? []; ?>
        <div class="seniman-blok">
            <article class="artist-card">
                <?= tampilGambar($s["foto"], $s["nama_seniman"]) ?>
                <h3><?= e($s["nama_seniman"]) ?></h3>
                <p><?= (int)$s["jumlah"] ?> karya dalam koleksi Artévia.</p>
            </article>

            <div class="karya-grid">
                <?php foreach ($karya as $k): ?>
                <article class="collection-card">
                    <?= tampilGambar($k["gambar_cover"], $k["judul_koleksi"]) ?>
                    <h3><?= e($k["judul_koleksi"]) ?></h3>
                    <p class="meta-kartu"><?= e($k["kategori_koleksi"]) ?><?= $k["tahun_perolehan"] !== null ? " · " . e($k["tahun_perolehan"]) : "" ?></p>
                    <a href="detail_koleksi.php?id=<?= (int)$k["id_koleksi"] ?>" class="button">Lihat Detail</a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>
<?php }

function kartuKoleksi($k) { ?>
    <article class="collection-card">
        <?= tampilGambar($k["gambar_cover"], $k["judul_koleksi"]) ?>
        <h3><?= e($k["judul_koleksi"]) ?></h3>
        <p class="meta-kartu">
            <?= e($k["nama_seniman"]) ?><?= $k["tahun_perolehan"] !== null ? " · " . e($k["tahun_perolehan"]) : "" ?><br>
            <?= e($k["kategori_koleksi"]) ?><?= $k["ruang_pamer"] ? " · " . e($k["ruang_pamer"]) : "" ?>
        </p>
        <a href="detail_koleksi.php?id=<?= (int)$k["id_koleksi"] ?>" class="button">Lihat Detail</a>
    </article>
<?php }

function seksiKoleksi($judul, $daftar) { ?>
<section class="collection-section">
    <h2><?= e($judul) ?> (<?= count($daftar) ?>)</h2>
    <div class="collection-container">
        <?php foreach ($daftar as $k) { kartuKoleksi($k); } ?>
    </div>
</section>
<?php }

function seksiPameran($daftar, $hari_ini) { ?>
<section class="exhibition-section" style="max-width:1180px;margin:0 auto;padding:clamp(30px,5vw,60px) clamp(20px,4vw,48px);">
    <h2>Pameran (<?= count($daftar) ?>)</h2>
    <div class="exhibition-container">
        <?php foreach ($daftar as $p): ?>
            <?php
            if ($hari_ini >= $p["tanggal_mulai"] && $hari_ini <= $p["tanggal_selesai"]) { $st = "berlangsung"; $label = "Sedang Berlangsung"; }
            elseif ($p["tanggal_mulai"] > $hari_ini)                                    { $st = "akan";        $label = "Akan Datang"; }
            else                                                                        { $st = "berakhir";    $label = "Berakhir"; }
            $sisa = (int)$p["kuota"] - (int)$p["terjual"];
            ?>
            <article class="exhibition-card <?= e($st) ?>">
                <img src="<?= e(gambarPameranCari($p["gambar"])) ?>" alt="<?= e($p["tema"]) ?>">
                <span class="status-pameran status-<?= e($st) ?>"><?= e($label) ?></span>
                <h3><?= e($p["tema"]) ?></h3>
                <p class="meta-kartu">
                    <?= e(date("d M Y", strtotime($p["tanggal_mulai"]))) ?> - <?= e(date("d M Y", strtotime($p["tanggal_selesai"]))) ?><br>
                    Sisa kuota: <?= $sisa ?>
                </p>
                <p><?= e(potong($p["deskripsi"], 110)) ?></p>
                <?php if ($st !== "berakhir" && $sisa > 0): ?>
                    <a href="formulir.php" class="button">Beli Tiket</a>
                <?php else: ?>
                    <span class="button"><?= $st === "berakhir" ? "Berakhir" : "Sold Out" ?></span>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php }

/* ---------- Ambil data ---------- */
$kata    = trim(strip_tags($_GET["q"] ?? ""));
$pameran = $koleksi = $seniman = [];

if ($kata !== "") {
    $r = cariPameran($koneksi, $kata);
    if ($r) { $pameran = mysqli_fetch_all($r, MYSQLI_ASSOC); }

    $r = cariKoleksi($koneksi, $kata);
    if ($r) { $koleksi = mysqli_fetch_all($r, MYSQLI_ASSOC); }

    $r = cariSeniman($koneksi, $kata);
    if ($r) { $seniman = mysqli_fetch_all($r, MYSQLI_ASSOC); }
}

/* Pisahkan: karya milik seniman yang cocok vs koleksi lain */
$karya_seniman = [];     // [nama seniman => [karya, ...]]
$koleksi_lain  = [];
$nama_cocok    = [];
foreach ($seniman as $s) {
    $nama_cocok[mb_strtolower($s["nama_seniman"])] = $s["nama_seniman"];
    $karya_seniman[$s["nama_seniman"]] = [];
}
foreach ($koleksi as $k) {
    $kunci = mb_strtolower($k["nama_seniman"]);
    if (isset($nama_cocok[$kunci])) {
        $karya_seniman[$nama_cocok[$kunci]][] = $k;
    } else {
        $koleksi_lain[] = $k;
    }
}

$n_pameran = count($pameran);
$n_koleksi = count($koleksi);
$n_seniman = count($seniman);
$total     = $n_pameran + $n_koleksi + $n_seniman;
$hari_ini  = date("Y-m-d");

$judul_halaman = "Hasil Pencarian";
$halaman_penuh = true;
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section" style="max-width:900px;">
    <h2>Pencarian</h2>
    <form method="GET" action="cari.php" class="form-cari">
        <label for="q">Cari koleksi, seniman, atau pameran</label>
        <input type="text" id="q" name="q" value="<?= e($kata) ?>" placeholder="Contoh: Van Gogh, Lukisan, Panji" autofocus>
        <button type="submit">Cari</button>
    </form>

    <?php if ($kata !== ""): ?>
        <p style="margin-top:18px;">
            <?= $total ?> hasil untuk &ldquo;<b><?= e($kata) ?></b>&rdquo;
            (<?= $n_seniman ?> seniman, <?= $n_koleksi ?> koleksi, <?= $n_pameran ?> pameran)
        </p>
    <?php endif; ?>
</section>

<?php if ($kata !== "" && $total === 0): ?>
    <p style="text-align:center;padding:30px 20px;">Tidak ada hasil yang cocok. Coba kata kunci lain.</p>
<?php endif; ?>

<?php
if ($n_seniman > 0) {
    /* Ada seniman yang cocok: profil + karyanya, lalu koleksi lain, lalu pameran */
    seksiSenimanBlok($seniman, $karya_seniman);
    if (count($koleksi_lain) > 0) { seksiKoleksi("Koleksi Lainnya", $koleksi_lain); }
    if ($n_pameran > 0)           { seksiPameran($pameran, $hari_ini); }
} else  {
    /* Tidak ada seniman: pameran -> koleksi */
    if ($n_pameran > 0) { seksiPameran($pameran, $hari_ini); }
    if ($n_koleksi > 0) { seksiKoleksi("Koleksi", $koleksi); }
}
?>

<?php include __DIR__ . "/layout/footer.php"; ?>