<?php
// model/pameran.php : MODEL - seluruh akses data tabel pameran + validasi form

function ambilInputPameran() {
    return [
        "tema"      => trim(strip_tags($_POST["tema"] ?? "")),
        "deskripsi" => trim(strip_tags($_POST["deskripsi"] ?? "")),
        "mulai"     => trim($_POST["tanggal_mulai"] ?? ""),
        "selesai"   => trim($_POST["tanggal_selesai"] ?? ""),
        "kuota"     => trim($_POST["kuota"] ?? ""),
        "terjual"   => trim($_POST["terjual"] ?? "") === "" ? "0" : trim($_POST["terjual"]),
    ];
}

function tanggalValid($t) {
    $x = DateTime::createFromFormat("Y-m-d", $t);
    return $x && $x->format("Y-m-d") === $t;
}

function validasiPameran($d, &$errors) {
    if (mb_strlen($d["tema"]) < 3 || mb_strlen($d["tema"]) > 150) {
        $errors[] = "Tema pameran harus 3 sampai 150 karakter.";
    }
    if (mb_strlen($d["deskripsi"]) < 10 || mb_strlen($d["deskripsi"]) > 1000) {
        $errors[] = "Deskripsi harus 10 sampai 1000 karakter.";
    }
    $tgl_ok = true;
    if (!tanggalValid($d["mulai"]))   { $errors[] = "Tanggal mulai tidak valid.";   $tgl_ok = false; }
    if (!tanggalValid($d["selesai"])) { $errors[] = "Tanggal selesai tidak valid."; $tgl_ok = false; }
    if ($tgl_ok && $d["selesai"] < $d["mulai"]) {
        $errors[] = "Tanggal selesai tidak boleh lebih awal dari tanggal mulai.";
    }
    $kuota_ok = ctype_digit($d["kuota"]) && (int)$d["kuota"] >= 1 && (int)$d["kuota"] <= 100000;
    if (!$kuota_ok) { $errors[] = "Kuota tiket harus berupa angka 1 sampai 100000."; }
    if (!ctype_digit($d["terjual"])) {
        $errors[] = "Tiket terjual harus berupa angka (0 atau lebih).";
    } elseif ($kuota_ok && (int)$d["terjual"] > (int)$d["kuota"]) {
        $errors[] = "Tiket terjual tidak boleh melebihi kuota.";
    }
}

// Status pameran berdasarkan tanggal hari ini: berlangsung | akan | berakhir
function statusPameran($mulai, $selesai, $hari_ini) {
    if ($hari_ini >= $mulai && $hari_ini <= $selesai) { return "berlangsung"; }
    if ($mulai > $hari_ini)                           { return "akan"; }
    return "berakhir";
}

function ambilSemuaPameran($koneksi) {
    return mysqli_query($koneksi,
        "SELECT id_pameran, tema, deskripsi, tanggal_mulai, tanggal_selesai, kuota, terjual, gambar
         FROM pameran_artevia ORDER BY tanggal_mulai DESC");
}

function ambilSatuPameran($koneksi, $id) {
    $data = null;
    $stmt = mysqli_prepare($koneksi,
        "SELECT id_pameran, tema, deskripsi, tanggal_mulai, tanggal_selesai, kuota, terjual, gambar
         FROM pameran_artevia WHERE id_pameran = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res  = mysqli_stmt_get_result($stmt);
        $data = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
    }
    return $data;
}

// Mengembalikan "ok", "duplikat" (tema kembar), atau "gagal"
function tambahPameran($koneksi, $d, $gambar) {
    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO pameran_artevia (tema, deskripsi, tanggal_mulai, tanggal_selesai, kuota, terjual, gambar)
         VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) { return "gagal"; }
    $tema = $d["tema"]; $desk = $d["deskripsi"]; $mulai = $d["mulai"]; $selesai = $d["selesai"];
    $kuota = (int)$d["kuota"]; $terjual = (int)$d["terjual"];
    mysqli_stmt_bind_param($stmt, "ssssiis", $tema, $desk, $mulai, $selesai, $kuota, $terjual, $gambar);
    $ok   = mysqli_stmt_execute($stmt);
    $kode = mysqli_stmt_errno($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) { return "ok"; }
    return ($kode == 1062) ? "duplikat" : "gagal";
}

// $gambar = nama file baru, atau null untuk mempertahankan poster lama
function ubahPameran($koneksi, $id, $d, $gambar = null) {
    $tema = $d["tema"]; $desk = $d["deskripsi"]; $mulai = $d["mulai"]; $selesai = $d["selesai"];
    $kuota = (int)$d["kuota"]; $terjual = (int)$d["terjual"];

    if ($gambar !== null) {
        $stmt = mysqli_prepare($koneksi,
            "UPDATE pameran_artevia SET tema=?, deskripsi=?, tanggal_mulai=?, tanggal_selesai=?, kuota=?, terjual=?, gambar=?
             WHERE id_pameran=?");
        if (!$stmt) { return "gagal"; }
        mysqli_stmt_bind_param($stmt, "ssssiisi", $tema, $desk, $mulai, $selesai, $kuota, $terjual, $gambar, $id);
    } else {
        $stmt = mysqli_prepare($koneksi,
            "UPDATE pameran_artevia SET tema=?, deskripsi=?, tanggal_mulai=?, tanggal_selesai=?, kuota=?, terjual=?
             WHERE id_pameran=?");
        if (!$stmt) { return "gagal"; }
        mysqli_stmt_bind_param($stmt, "ssssiii", $tema, $desk, $mulai, $selesai, $kuota, $terjual, $id);
    }
    $ok   = mysqli_stmt_execute($stmt);
    $kode = mysqli_stmt_errno($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) { return "ok"; }
    return ($kode == 1062) ? "duplikat" : "gagal";
}

function ambilGambarPameran($koneksi, $id) {
    $gambar = null;
    $stmt = mysqli_prepare($koneksi, "SELECT gambar FROM pameran_artevia WHERE id_pameran = ?");
    if (!$stmt) { return null; }
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $gambar);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $gambar;
}

function hapusPameran($koneksi, $id) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM pameran_artevia WHERE id_pameran = ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $terhapus = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $terhapus > 0;
}
