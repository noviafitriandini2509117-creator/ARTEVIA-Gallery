<?php
// pameran.php : daftar pameran bulanan + tombol beli tiket
require __DIR__ . "/service/auth.php";
include __DIR__ . "/data_pameran.php";
function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, "UTF-8"); }

$hari_ini = date("Y-m-d");
$judul_halaman = "Pameran";
$halaman_penuh = true;
include __DIR__ . "/layout/header.php";
?>
<section class="exhibition-section" style="max-width:1180px;margin:0 auto;padding:clamp(44px,6vw,84px) clamp(20px,4vw,48px);">
    <h2>Pameran</h2>
    <div class="exhibition-container">
        <?php foreach ($daftar_pameran as $p): ?>
            <?php
            $sisa = $p["kuota"] - $p["terjual"];
            if ($hari_ini >= $p["mulai"] && $hari_ini <= $p["selesai"]) { $status = "Sedang berlangsung"; }
            elseif ($p["mulai"] > $hari_ini)                            { $status = "Akan datang"; }
            else                                                        { $status = "Berakhir"; }
            ?>
            <article class="exhibition-card">
                <img src="<?= e($p["gambar"]) ?>" alt="<?= e($p["tema"]) ?>">
                <h3><?= e($p["tema"]) ?></h3>
                <p class="meta-kartu"><?= e($p["tanggal"]) ?> · <?= e($status) ?><br>Sisa kuota: <?= (int)$sisa ?></p>
                <p><?= e($p["deskripsi"]) ?></p>
                <?php if ($status !== "Berakhir" && $sisa > 0): ?>
                    <a href="formulir.php" class="button">Beli Tiket</a>
                <?php else: ?>
                    <span class="button"><?= $sisa <= 0 ? "Sold Out" : "Berakhir" ?></span>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>


