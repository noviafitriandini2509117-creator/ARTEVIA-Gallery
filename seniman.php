<?php
// seniman.php : profil seniman + semua karyanya dari koleksi
require __DIR__ . "/service/auth.php";
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/koleksi.php";

$seniman = ambilDaftarSeniman($koneksi);

$judul_halaman = "Seniman";
$halaman_penuh = true;
include __DIR__ . "/layout/header.php";
?>
<section class="artists-section">
    <h2>Seniman</h2>

    <?php if ($seniman && mysqli_num_rows($seniman) > 0): ?>
        <?php while ($s = mysqli_fetch_assoc($seniman)): ?>
            <?php $karya = ambilKaryaSeniman($koneksi, $s["nama_seniman"]); ?>
            <div class="seniman-blok">
                <article class="artist-card">
                    <?= tampilGambar($s["foto"], $s["nama_seniman"]) ?>
                    <h3><?= e($s["nama_seniman"]) ?></h3>
                    <p><?= (int)$s["jumlah"] ?> karya dalam koleksi Artévia.</p>
                    <a href="detail_seniman.php?nama=<?= urlencode($s["nama_seniman"]) ?>" class="button">Lihat Profil</a>                    </article>

                </article>

                <div class="karya-grid">
                    <?php if ($karya): while ($k = mysqli_fetch_assoc($karya)): ?>
                    <article class="collection-card">
                        <?= tampilGambar($k["gambar_cover"], $k["judul_koleksi"]) ?>
                        <h3><?= e($k["judul_koleksi"]) ?></h3>
                        <p class="meta-kartu"><?= e($k["kategori_koleksi"]) ?><?= $k["tahun_perolehan"] !== null ? " · " . e($k["tahun_perolehan"]) : "" ?></p>
                        <a href="detail_koleksi.php?id=<?= (int)$k["id_koleksi"] ?>" class="button">Lihat Detail</a>
                    </article>
                    <?php endwhile; endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center;">Belum ada data seniman.</p>
    <?php endif; ?>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>