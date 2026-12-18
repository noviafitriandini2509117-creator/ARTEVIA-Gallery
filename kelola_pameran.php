<?php
// kelola_pameran.php : daftar pameran (khusus kurator) + tombol Tambah / Edit / Hapus
require __DIR__ . "/service/auth.php";
wajibLogin();
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/pameran.php";

$pesan = $_SESSION["pesan"] ?? "";
unset($_SESSION["pesan"]);

$hasil    = ambilSemuaPameran($koneksi);
$hari_ini = date("Y-m-d");
$label    = ["berlangsung" => "Sedang berlangsung", "akan" => "Akan datang", "berakhir" => "Berakhir"];

$judul_halaman = "Kelola Pameran";
include __DIR__ . "/layout/header.php";
?>
<section class="ticket-section">
    <h2>Kelola Pameran</h2>
    <p>
        <a href="tambah_pameran.php" class="button">+ Tambah Pameran</a>
        <a href="katalog.php" class="button button-ghost">Kelola Koleksi</a>
    </p>

    <?php if ($pesan !== ""): ?>
        <div class="alert-sukses"><?= e($pesan) ?></div>
    <?php endif; ?>

    <?php if (!$hasil): ?>
        <div class="alert-error">Data gagal dibaca: <?= e(mysqli_error($koneksi)) ?><br>
            Pastikan <b>database/tambah_tabel_pameran.sql</b> sudah dijalankan di phpMyAdmin.</div>
    <?php elseif (mysqli_num_rows($hasil) === 0): ?>
        <p>Belum ada pameran. <a href="tambah_pameran.php">Tambah pameran</a>.</p>
    <?php else: ?>
        <p>Total pameran: <strong><?= mysqli_num_rows($hasil) ?></strong></p>
        <div class="tabel-wrap">
        <table>
            <tr>
                <th>No</th><th>Poster</th><th>Tema</th><th>Periode</th>
                <th>Status</th><th class="angka">Terjual / Kuota</th><th>Aksi</th>
            </tr>
            <?php $no = 1; ?>
            <?php while ($p = mysqli_fetch_assoc($hasil)): ?>
                <?php
                $st     = statusPameran($p["tanggal_mulai"], $p["tanggal_selesai"], $hari_ini);
                $periode = date("d M Y", strtotime($p["tanggal_mulai"])) . " - " . date("d M Y", strtotime($p["tanggal_selesai"]));
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <?php if (!empty($p["gambar"]) && is_file(__DIR__ . "/uploads/" . basename($p["gambar"]))): ?>
                            <img src="uploads/<?= e($p["gambar"]) ?>" alt="Poster <?= e($p["tema"]) ?>"
                                 style="width:70px;height:52px;object-fit:cover;border-radius:4px;">
                        <?php else: ?>-<?php endif; ?>
                    </td>
                    <td><?= e($p["tema"]) ?></td>
                    <td><?= e($periode) ?></td>
                    <td><span class="status-pameran status-<?= e($st) ?>"><?= e($label[$st]) ?></span></td>
                    <td class="angka"><?= (int)$p["terjual"] ?> / <?= (int)$p["kuota"] ?></td>
                    <td>
                        <div class="aksi-baris">
                            <a href="edit_pameran.php?id=<?= (int)$p["id_pameran"] ?>" class="button">Edit</a>
                            <form method="POST" action="hapus_pameran.php"
                                  onsubmit="return confirm('Hapus pameran ini? Data tidak dapat dikembalikan.');">
                                <input type="hidden" name="id_pameran" value="<?= (int)$p["id_pameran"] ?>">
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
