<?php
// model/pengunjung.php : MODEL akun pengunjung (tabel pengunjung_artevia)

function cariPengunjung($koneksi, $email) {
    $data = null;
    $stmt = mysqli_prepare($koneksi,
        "SELECT id_pengunjung, nama_lengkap, email, no_hp, password_hash
         FROM pengunjung_artevia WHERE email = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res  = mysqli_stmt_get_result($stmt);
        $data = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
    }
    return $data;
}

// Mengembalikan id baru, "duplikat" (email sudah terdaftar), atau "gagal"
function daftarPengunjung($koneksi, $nama, $email, $hp, $hash) {
    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO pengunjung_artevia (nama_lengkap, email, no_hp, password_hash) VALUES (?, ?, ?, ?)");
    if (!$stmt) { return "gagal"; }
    $hp = ($hp === "") ? null : $hp;
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $hp, $hash);
    $ok   = mysqli_stmt_execute($stmt);
    $kode = mysqli_stmt_errno($stmt);
    $id   = mysqli_stmt_insert_id($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) { return (int)$id; }
    return ($kode == 1062) ? "duplikat" : "gagal";
}
