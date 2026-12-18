<?php
// service/helper.php : fungsi bantu (pilihan, validasi, gambar, tampilan)

function e($teks) {                      // singkatan htmlspecialchars
    return htmlspecialchars((string)$teks, ENT_QUOTES, "UTF-8");
}

function daftarKategori() {
    return ["Lukisan", "Patung", "Fotografi", "Seni Grafis", "Instalasi", "Lainnya"];
}

function daftarRuang() {
    return ["Galeri Utama", "Ruang Pamer A", "Ruang Pamer B", "Ruang Pamer C", "Ruang Penyimpanan"];
}

function potong($teks, $maks = 110) {    // ringkasan teks untuk kartu
    $teks = trim((string)$teks);
    if (mb_strlen($teks) <= $maks) { return $teks; }
    return mb_substr($teks, 0, $maks - 1) . "…";
}

// Menampilkan gambar, atau kotak pengganti bila belum ada gambar
function tampilGambar($nama, $alt, $kelas = "") {
    $atr = $kelas !== "" ? ' class="' . e($kelas) . '"' : "";
    if ($nama && is_file(__DIR__ . "/../uploads/" . basename($nama))) {
        return '<img' . $atr . ' src="uploads/' . e($nama) . '" alt="' . e($alt) . '">';
    }
    return '<div class="tanpa-gambar" role="img" aria-label="' . e($alt) . '"><span>Belum ada gambar</span></div>';
}

// ---------- Form koleksi ----------
function ambilInputKoleksi() {
    return [
        "nomor"     => trim(strip_tags($_POST["nomor_inventaris"] ?? "")),
        "judul"     => trim(strip_tags($_POST["judul_koleksi"] ?? "")),
        "seniman"   => trim(strip_tags($_POST["nama_seniman"] ?? "")),
        "medium"    => trim(strip_tags($_POST["medium_teknik"] ?? "")),
        "tahun"     => trim($_POST["tahun_perolehan"] ?? ""),
        "kategori"  => $_POST["kategori_koleksi"] ?? "",
        "ruang"     => $_POST["ruang_pamer"] ?? "",
        "deskripsi" => trim(strip_tags($_POST["deskripsi_kuratorial"] ?? "")),
    ];
}

function validasiKoleksi($d, &$errors) {
    if (!preg_match("/^[A-Za-z0-9\-\/]{3,30}$/", $d["nomor"])) {
        $errors[] = "Nomor inventaris 3-30 karakter (huruf, angka, tanda - atau /).";
    }
    if (mb_strlen($d["judul"]) < 3 || mb_strlen($d["judul"]) > 150) {
        $errors[] = "Judul karya harus 3 sampai 150 karakter.";
    }
    if (mb_strlen($d["seniman"]) < 2 || mb_strlen($d["seniman"]) > 100) {
        $errors[] = "Nama seniman harus 2 sampai 100 karakter.";
    }
    if ($d["medium"] !== "" && mb_strlen($d["medium"]) > 100) {      // medium opsional
        $errors[] = "Medium/teknik maksimal 100 karakter.";
    }
    if ($d["tahun"] !== "" && (!ctype_digit($d["tahun"]) || (int)$d["tahun"] < 1000 || (int)$d["tahun"] > (int)date("Y"))) {
        $errors[] = "Tahun harus berupa tahun yang valid (1000 - " . date("Y") . ").";
    }
    if (!in_array($d["kategori"], daftarKategori(), true)) {
        $errors[] = "Silakan pilih kategori koleksi.";
    }
    if (mb_strlen($d["deskripsi"]) > 1000) {
        $errors[] = "Deskripsi kuratorial maksimal 1000 karakter.";
    }
}

// ---------- Gambar ----------
// $awalan = awalan nama file ("cover_" untuk sampul karya, "seniman_" untuk foto seniman)
function validasiGambar($f, &$errors, $awalan = "cover_") {
    if (!is_array($f) || $f["error"] === UPLOAD_ERR_NO_FILE) { return null; }
    if ($f["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "Upload gambar gagal (kode kesalahan " . $f["error"] . ").";
        return null;
    }
    if ($f["size"] > 2 * 1024 * 1024) {
        $errors[] = "Ukuran gambar maksimal 2 MB.";
        return null;
    }
    $tipe_ok  = ["jpg" => "image/jpeg", "jpeg" => "image/jpeg", "png" => "image/png", "webp" => "image/webp"];
    $ekstensi = strtolower(pathinfo($f["name"], PATHINFO_EXTENSION));
    $info     = @getimagesize($f["tmp_name"]);
    if (!isset($tipe_ok[$ekstensi]) || $info === false || $info["mime"] !== $tipe_ok[$ekstensi]) {
        $errors[] = "Gambar harus berformat JPG, PNG, atau WEBP yang valid.";
        return null;
    }
    return ["nama" => $awalan . bin2hex(random_bytes(8)) . "." . $ekstensi, "tmp" => $f["tmp_name"]];
}

function simpanGambar($info) {
    $folder = dirname(__DIR__) . "/uploads/";
    if (!is_dir($folder)) { mkdir($folder, 0777, true); }
    return move_uploaded_file($info["tmp"], $folder . $info["nama"]);
}

function hapusFileGambar($nama) {
    if ($nama) {
        $path = dirname(__DIR__) . "/uploads/" . basename($nama);
        if (is_file($path)) { unlink($path); }
    }
}