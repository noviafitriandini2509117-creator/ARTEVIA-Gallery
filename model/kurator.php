<?php
// model/kurator.php : MODEL akun kurator (tabel kurator)
function cariKurator($koneksi, $username) {
    $data = null;
    $stmt = mysqli_prepare($koneksi,
        "SELECT id_kurator, username, password_hash, nama_lengkap FROM kurator WHERE username = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res  = mysqli_stmt_get_result($stmt);
        $data = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
    }
    return $data;
}
