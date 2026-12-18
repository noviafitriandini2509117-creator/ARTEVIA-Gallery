<?php
require __DIR__ . "/service/auth_pengunjung.php";
wajibLoginPengunjung();
// formulir.php : pemesanan tiket pameran Artévia Gallery (form + pemrosesan PHP)
$judul_halaman = "Pesan Tiket";
include "layout/header.php";
include __DIR__ . "/data_pameran.php";

/* ============================================================
   1. SEQUENCE : deklarasi variabel dan data tetap
   ============================================================ */
$maks_tiket  = 10;   // batas tiket per transaksi
$batas_umum  = 5;    // tiket umum dapat diskon jika LEBIH dari 5
$persen_umum = 10;   // besar diskon (%)
$hari_ini    = date("Y-m-d");

$harga_jenis   = ["Pelajar" => 25000, "Umum" => 40000, "Anak" => 15000];
$daftar_sesi   = ["Sesi 1 (09.00 - 12.00)", "Sesi 2 (13.00 - 16.00)", "Sesi 3 (17.00 - 20.00)"];
$harga_layanan = ["Audio Guide" => 15000, "Katalog Pameran" => 50000, "Tote Bag" => 35000];
$daftar_bayar  = ["QRIS", "GoPay", "OVO", "DANA", "Transfer BCA", "Transfer Mandiri", "Transfer BNI"];

// Nilai awal form (kosong)
$nama = $email = $hp = $pameran_dipilih = $tanggal = $jenis = $sesi = $bayar = $catatan = "";
$nama  = $_SESSION["pengunjung"]["nama"];
$email = $_SESSION["pengunjung"]["email"];
$hp    = $_SESSION["pengunjung"]["hp"];
$jumlah   = 1;
$tambahan = [];
$setuju   = false;

$errors   = [];
$berhasil = false;

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}

/* ============================================================
   2. SELECTION : baca input dan validasi sisi server
   ============================================================ */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama            = trim($_POST["nama"] ?? "");
    $email           = trim($_POST["email"] ?? "");
    $hp              = trim($_POST["hp"] ?? "");
    $pameran_dipilih = $_POST["pameran"] ?? "";
    $tanggal         = $_POST["tanggal"] ?? "";
    $jumlah          = (int) ($_POST["jumlah"] ?? 0);
    $jenis           = $_POST["jenis"] ?? "";
    $sesi            = $_POST["sesi"] ?? "";
    $tambahan        = $_POST["tambahan"] ?? [];
    $bayar           = $_POST["bayar"] ?? "";
    $catatan         = trim($_POST["catatan"] ?? "");
    $setuju          = isset($_POST["setuju"]);

    // Cari data pameran yang dipilih
    $pameran = null;
    $nomor_pameran = 0;
    foreach ($daftar_pameran as $idx => $item) {
        if ($item["tema"] === $pameran_dipilih) {
            $pameran = $item;
            $nomor_pameran = $idx + 1;
        }
    }

    if (!preg_match("/^[A-Za-z\s.']{3,50}$/", $nama)) {
        $errors[] = "Nama hanya boleh huruf (3-50 karakter).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    if (!preg_match("/^08[0-9]{8,11}$/", $hp)) {
        $errors[] = "Nomor HP harus diawali 08 dengan total 10-13 digit.";
    }
    if ($pameran === null) {
        $errors[] = "Silakan pilih pameran.";
    }
    if ($jumlah < 1 || $jumlah > $maks_tiket) {
        $errors[] = "Jumlah tiket harus antara 1 sampai $maks_tiket.";
    }
    if (!isset($harga_jenis[$jenis])) {
        $errors[] = "Silakan pilih jenis tiket.";
    }
    if (!in_array($sesi, $daftar_sesi)) {
        $errors[] = "Silakan pilih sesi kunjungan.";
    }
    if (!in_array($bayar, $daftar_bayar)) {
        $errors[] = "Silakan pilih metode pembayaran.";
    }
    if (!$setuju) {
        $errors[] = "Anda harus menyetujui syarat dan ketentuan.";
    }

    // Validasi yang bergantung pada pameran terpilih
    if ($pameran !== null) {
        if ($tanggal < $pameran["mulai"] || $tanggal > $pameran["selesai"]) {
            $errors[] = "Tanggal kunjungan harus dalam periode pameran ("
                      . $pameran["tanggal"] . ").";
        }
        $sisa_kuota = $pameran["kuota"] - $pameran["terjual"];
        if ($jumlah > $sisa_kuota) {
            $errors[] = "Kuota tidak mencukupi. Sisa kuota: $sisa_kuota tiket.";
        }
    }

    /* ========================================================
       3. Perhitungan harga (jika tidak ada error)
       ======================================================== */
    if (count($errors) === 0) {
        $harga_satuan = $harga_jenis[$jenis];
        $subtotal     = $harga_satuan * $jumlah;

        // Diskon: tiket Umum lebih dari 5
        if ($jenis === "Umum" && $jumlah > $batas_umum) {
            $persen_diskon = $persen_umum;
        } else {
            $persen_diskon = 0;
        }
        $potongan    = $subtotal * $persen_diskon / 100;
        $total_tiket = $subtotal - $potongan;

        // ITERATION : jumlahkan layanan tambahan
        $total_layanan = 0;
        $layanan_ok    = [];
        foreach ($tambahan as $nama_layanan) {
            if (isset($harga_layanan[$nama_layanan])) {
                $total_layanan += $harga_layanan[$nama_layanan];
                $layanan_ok[]   = $nama_layanan;
            }
        }

        $total_bayar = $total_tiket + $total_layanan;

        // ITERATION : kode tiket sebanyak jumlah tiket
        $kode_tiket = [];
        $nomor_awal = $pameran["terjual"] + 1;
        for ($i = 0; $i < $jumlah; $i++) {
            $kode_tiket[] = sprintf("ART-%02d-%04d", $nomor_pameran, $nomor_awal + $i);
        }
        $berhasil = true;
    }
}
?>

<!-- ================= FORMULIR PEMESANAN TIKET ================= -->
<section class="form-section">
    <h2>Buy Exhibition Ticket</h2>
    <p class="form-note">Kolom bertanda <span class="req">*</span> wajib diisi.</p>

    <?php if (count($errors) > 0): ?>
        <div class="alert-error">
            <strong>Pesanan belum bisa diproses:</strong>
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="formulir.php" method="POST" class="gallery-form">

        <div class="form-group">
            <label for="nama">Nama pemesan <span class="req">*</span></label>
            <input type="text" id="nama" name="nama"
                   value="<?= htmlspecialchars($nama) ?>"
                   placeholder="Contoh: Novia Fitriandini"
                   pattern="[A-Za-z\s.']{3,50}"
                   title="Hanya huruf, minimal 3 karakter"
                   required>
        </div>

        <div class="form-group">
            <label for="email">Email (untuk e-tiket) <span class="req">*</span></label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($email) ?>"
                   placeholder="nama@email.com" required>
        </div>

        <div class="form-group">
            <label for="hp">Nomor HP <span class="req">*</span></label>
            <input type="tel" id="hp" name="hp"
                   value="<?= htmlspecialchars($hp) ?>"
                   placeholder="081234567890"
                   pattern="08[0-9]{8,11}"
                   title="Diawali 08, total 10 sampai 13 digit angka"
                   required>
        </div>

        <div class="form-group">
            <label for="pameran">Pilih pameran <span class="req">*</span></label>
            <select id="pameran" name="pameran" required>
                <option value="">-- Pilih pameran --</option>
                <?php foreach ($daftar_pameran as $p): ?>
                    <?php
                    if ($hari_ini >= $p["mulai"] && $hari_ini <= $p["selesai"]) {
                        $label_status = " (Sedang berlangsung)";
                    } elseif ($p["mulai"] > $hari_ini) {
                        $label_status = " (Akan datang)";
                    } else {
                        $label_status = " (Berakhir)";
                    }
                    ?>
                    <option value="<?= htmlspecialchars($p["tema"]) ?>" <?= $pameran_dipilih === $p["tema"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($p["tema"]) . $label_status ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal">Tanggal kunjungan <span class="req">*</span></label>
            <input type="date" id="tanggal" name="tanggal"
                   value="<?= htmlspecialchars($tanggal) ?>"
                   min="<?= $hari_ini ?>" required>
        </div>

        <div class="form-group">
            <label for="jumlah">Jumlah tiket (maks. <?= $maks_tiket ?>) <span class="req">*</span></label>
            <input type="number" id="jumlah" name="jumlah"
                   min="1" max="<?= $maks_tiket ?>" value="<?= $jumlah ?>"
                   title="Isi angka 1 sampai <?= $maks_tiket ?>" required>
        </div>

        <fieldset class="form-group">
            <legend>Jenis tiket <span class="req">*</span></legend>
            <?php foreach ($harga_jenis as $nama_jenis => $harga): ?>
                <label class="choice"><input type="radio" name="jenis" value="<?= $nama_jenis ?>" data-harga="<?= $harga ?>"
                    <?= $jenis === $nama_jenis ? "checked" : "" ?> required>
                    <?= $nama_jenis == "Pelajar" ? "Pelajar / Mahasiswa" : ($nama_jenis == "Anak" ? "Anak (&lt; 12 th)" : "Umum") ?> &middot; <?= rupiah($harga) ?></label>
            <?php endforeach; ?>
        </fieldset>

        <fieldset class="form-group">
            <legend>Sesi kunjungan <span class="req">*</span></legend>
            <?php foreach ($daftar_sesi as $s): ?>
                <label class="choice"><input type="radio" name="sesi" value="<?= $s ?>" <?= $sesi === $s ? "checked" : "" ?> required>
                    <?= substr($s, strpos($s, "(") + 1, -1) ?></label>
            <?php endforeach; ?>
        </fieldset>

        <fieldset class="form-group">
            <legend>Layanan tambahan (opsional, boleh lebih dari satu)</legend>
            <?php foreach ($harga_layanan as $nama_layanan => $harga): ?>
                <label class="choice"><input type="checkbox" name="tambahan[]" value="<?= $nama_layanan ?>" data-harga="<?= $harga ?>"
                    <?= in_array($nama_layanan, $tambahan) ? "checked" : "" ?>>
                    <?= $nama_layanan ?> &middot; <?= rupiah($harga) ?></label>
            <?php endforeach; ?>
        </fieldset>

        <div class="form-group">
            <label for="bayar">Metode pembayaran <span class="req">*</span></label>
            <select id="bayar" name="bayar" required>
                <option value="">-- Pilih metode pembayaran --</option>
                <?php foreach ($daftar_bayar as $b): ?>
                    <option value="<?= $b ?>" <?= $bayar === $b ? "selected" : "" ?>><?= $b ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="catatan">Catatan (opsional)</label>
            <input type="text" id="catatan" name="catatan" value="<?= htmlspecialchars($catatan) ?>"
                   placeholder="Contoh: butuh akses kursi roda">
        </div>

        <div class="ringkasan-harga">
            <span>Total pembayaran</span>
            <strong id="total">Rp 0</strong>
        </div>

        <fieldset class="form-group">
            <label class="choice"><input type="checkbox" name="setuju" value="ya" <?= $setuju ? "checked" : "" ?> required>
                Saya setuju dengan syarat dan ketentuan kunjungan <span class="req">*</span></label>
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="button">Pesan Tiket</button>
            <a href="formulir.php" class="button button-ghost">Reset</a>
        </div>
    </form>
</section>

<!-- ================= HASIL PEMESANAN (PHP) ================= -->
<?php if ($berhasil): ?>
<section class="ticket-section" id="hasil">
    <h2>Rincian Pesanan</h2>
    <div class="alert-sukses">Pesanan berhasil. E-tiket akan dikirim ke <?= htmlspecialchars($email) ?>.</div>
    <table>
        <tr><td>Nama pemesan</td><td class="angka"><?= htmlspecialchars($nama) ?></td></tr>
        <tr><td>Pameran</td><td class="angka"><?= htmlspecialchars($pameran["tema"]) ?></td></tr>
        <tr><td>Tanggal &amp; sesi</td><td class="angka"><?= htmlspecialchars($tanggal) ?>, <?= htmlspecialchars($sesi) ?></td></tr>
        <tr><td>Jenis tiket</td><td class="angka"><?= $jenis ?></td></tr>
        <tr><td>Subtotal (<?= $jumlah ?> x <?= rupiah($harga_satuan) ?>)</td><td class="angka"><?= rupiah($subtotal) ?></td></tr>
        <tr><td>Diskon umum (<?= $persen_diskon ?>%)</td><td class="angka">- <?= rupiah($potongan) ?></td></tr>
        <tr><td>Layanan tambahan: <?= count($layanan_ok) ? implode(", ", $layanan_ok) : "tidak ada" ?></td><td class="angka">+ <?= rupiah($total_layanan) ?></td></tr>
        <tr><td>Metode pembayaran</td><td class="angka"><?= htmlspecialchars($bayar) ?></td></tr>
        <tr><td class="total">Total pembayaran</td><td class="angka total"><?= rupiah($total_bayar) ?></td></tr>
    </table>
    <p><strong>Kode tiket:</strong><br>
        <?php foreach ($kode_tiket as $kode): ?>
            <span class="kode"><?= $kode ?></span>
        <?php endforeach; ?>
    </p>
</section>
<?php endif; ?>

<!-- Hitung total otomatis (hanya tampilan; harga resmi dihitung PHP di atas) -->
<script>
    const form = document.querySelector(".gallery-form");

    function hitungTotal() {
        const jenis = form.querySelector('input[name="jenis"]:checked');
        const jumlah = parseInt(form.jumlah.value) || 0;
        let total = jenis ? parseInt(jenis.dataset.harga) * jumlah : 0;

        // diskon umum: lebih dari <?= $batas_umum ?> tiket
        if (jenis && jenis.value === "Umum" && jumlah > <?= $batas_umum ?>) {
            total = total * (100 - <?= $persen_umum ?>) / 100;
        }

        form.querySelectorAll('input[name="tambahan[]"]:checked').forEach(function (c) {
            total += parseInt(c.dataset.harga);
        });

        document.getElementById("total").textContent = "Rp " + total.toLocaleString("id-ID");
    }

    form.addEventListener("input", hitungTotal);
    form.addEventListener("reset", function () { setTimeout(hitungTotal, 0); });
    hitungTotal();
</script>

<?php include "layout/footer.php"; ?>
