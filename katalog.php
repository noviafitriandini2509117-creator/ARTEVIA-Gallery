<?php
// katalog.php : KELOLA KOLEKSI (khusus kurator) - daftar + cari + tombol Edit/Hapus
require __DIR__ . "/service/auth.php";
wajibLogin();
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/koleksi.php";

$pesan = $_SESSION["pesan"] ?? "";
unset($_SESSION["pesan"]);

// SEARCH
$kata     = trim(strip_tags($_GET["q"] ?? ""));
$kategori = $_GET["kategori"] ?? "";
$tahun    = trim($_GET["tahun"] ?? "");
if (!in_array($kategori, daftarKategori(), true)) { $kategori = ""; }
if ($tahun !== "" && !ctype_digit($tahun))        { $tahun = ""; }
$sedang_cari = ($kata !== "" || $kategori !== "" || $tahun !== "");

$hasil = cariKoleksi($koneksi, $kata, $kategori, $tahun);

$judul_halaman = "Kelola Koleksi";
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section">
    <h2>Kelola Koleksi</h2>
    <p><a href="tambah_koleksi.php" class="button">+ Tambah Koleksi</a></p>
    <a href="kelola_pameran.php" class="button button-ghost">Kelola Pameran</a>
    <form method="GET" action="katalog.php" class="form-cari">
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
        <?php if ($sedang_cari): ?><a href="katalog.php">Reset</a><?php endif; ?>
    </form>

    <?php if ($pesan !== ""): ?>
        <div class="alert-sukses" style="margin-top:16px;"><?= e($pesan) ?></div>
    <?php endif; ?>

    <?php if (!$hasil): ?>
        <div class="alert-error" style="margin-top:16px;">Data gagal dibaca: <?= e(mysqli_error($koneksi)) ?></div>
    <?php elseif (mysqli_num_rows($hasil) === 0): ?>
        <p style="margin-top:16px;"><?= $sedang_cari ? "Tidak ada koleksi yang cocok dengan pencarian." : "Belum ada koleksi." ?></p>
    <?php else: ?>
        <p style="margin-top:16px;"><?= $sedang_cari ? "Hasil pencarian: " : "Total koleksi: " ?><strong><?= mysqli_num_rows($hasil) ?></strong></p>
        <div class="tabel-wrap">
        <table>
            <tr>
                <th>No</th>
                <th>Cover</th>
                <th>No. Inventaris</th>
                <th>Judul Karya</th>
                <th>Seniman</th>
                <th>Kategori</th>
                <th>Tahun</th>
                <th>Ruang Pamer</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <?php if (!empty($row["gambar_cover"])): ?>
                            <img src="uploads/<?= e($row["gambar_cover"]) ?>" alt="Cover <?= e($row["judul_koleksi"]) ?>"
                                 style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                        <?php else: ?>-<?php endif; ?>
                    </td>
                    <td><?= e($row["nomor_inventaris"]) ?></td>
                    <td><?= e($row["judul_koleksi"]) ?></td>
                    <td><?= e($row["nama_seniman"]) ?></td>
                    <td><?= e($row["kategori_koleksi"]) ?></td>
                    <td><?= $row["tahun_perolehan"] !== null ? e($row["tahun_perolehan"]) : "-" ?></td>
                    <td><?= $row["ruang_pamer"] ? e($row["ruang_pamer"]) : "-" ?></td>
                    <td>
                        <div class="aksi-baris">
                            <a href="detail_koleksi.php?id=<?= (int)$row["id_koleksi"] ?>" class="button button-ghost">Lihat</a>
                            <a href="edit_koleksi.php?id=<?= (int)$row["id_koleksi"] ?>" class="button">Edit</a>
                            <form method="POST" action="hapus_koleksi.php"
                                  onsubmit="return confirm('Hapus koleksi ini? Data tidak dapat dikembalikan.');">
                                <input type="hidden" name="id_koleksi" value="<?= (int)$row["id_koleksi"] ?>">
                                <button type="submit" class="button">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . "/layout/footer.php"; ?>
