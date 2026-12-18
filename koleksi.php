<?php
// koleksi.php : KOLEKSI (publik) - cari & jelajahi karya dari database
require __DIR__ . "/service/auth.php";
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/koleksi.php";

$kata     = trim(strip_tags($_GET["q"] ?? ""));
$kategori = $_GET["kategori"] ?? "";
$tahun    = trim($_GET["tahun"] ?? "");
if (!in_array($kategori, daftarKategori(), true)) { $kategori = ""; }
if ($tahun !== "" && !ctype_digit($tahun))        { $tahun = ""; }
$sedang_cari = ($kata !== "" || $kategori !== "" || $tahun !== "");

$hasil = cariKoleksi($koneksi, $kata, $kategori, $tahun);

$judul_halaman = "Koleksi";
$halaman_penuh = true;
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section" style="max-width:900px;">
    <h2>Telusuri Koleksi</h2>
    <form method="GET" action="koleksi.php" class="form-cari">
        <label for="q">Cari (judul karya / nama seniman / kategori / tahun)</label>
        <input type="text" id="q" name="q" value="<?= e($kata) ?>" placeholder="Contoh: Starry Night, Van Gogh, Lukisan, 1889">
        <div class="baris-filter">
            <div>
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori">
                    <option value="">Semua kategori</option>
                    <?php foreach (daftarKategori() as $k): ?>
                        <option value="<?= e($k) ?>" <?= $kategori === $k ? "selected" : "" ?>><?= e($k) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="tahun">Tahun</label>
                <input type="number" id="tahun" name="tahun" value="<?= e($tahun) ?>" placeholder="Contoh: 1889">
            </div>
        </div>
        <button type="submit">Cari</button>
        <?php if ($sedang_cari): ?><a href="koleksi.php">Reset</a><?php endif; ?>
    </form>
</section>

<section class="collection-section">
    <?php if (!$hasil): ?>
        <div class="alert-error">Data gagal dibaca: <?= e(mysqli_error($koneksi)) ?></div>
    <?php elseif (mysqli_num_rows($hasil) === 0): ?>
        <p style="text-align:center;"><?= $sedang_cari ? "Tidak ada karya yang cocok dengan pencarian." : "Belum ada koleksi." ?></p>
    <?php else: ?>
        <p style="text-align:center;margin-bottom:36px;"><?= $sedang_cari ? "Hasil pencarian" : "Total koleksi" ?>: <strong><?= mysqli_num_rows($hasil) ?></strong> karya</p>
        <div class="collection-container">
            <?php while ($k = mysqli_fetch_assoc($hasil)): ?>
            <article class="collection-card">
                <?= tampilGambar($k["gambar_cover"], $k["judul_koleksi"]) ?>
                <h3><?= e($k["judul_koleksi"]) ?></h3>
                <p class="meta-kartu">
                    <?= e($k["nama_seniman"]) ?><?= $k["tahun_perolehan"] !== null ? " · " . e($k["tahun_perolehan"]) : "" ?><br>
                    <?= e($k["kategori_koleksi"]) ?><?= $k["ruang_pamer"] ? " · " . e($k["ruang_pamer"]) : "" ?>
                </p>
                <?php if (!empty($k["deskripsi_kuratorial"])): ?>
                    <p><?= e(potong($k["deskripsi_kuratorial"], 90)) ?></p>
                <?php endif; ?>
                <a href="detail_koleksi.php?id=<?= (int)$k["id_koleksi"] ?>" class="button">Lihat Detail</a>
            </article>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>
