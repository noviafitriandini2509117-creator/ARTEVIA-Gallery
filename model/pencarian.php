<?php
// model/pencarian.php : pencarian seniman dan pameran

function cariSeniman($koneksi, $kata, $batas = 0) {
    $sql = "SELECT k.nama_seniman, COUNT(*) AS jumlah,
                   p.foto_profil AS foto
            FROM daftar_koleksi k
            LEFT JOIN profil_seniman p ON p.nama_seniman = k.nama_seniman
            WHERE k.nama_seniman LIKE ? AND k.nama_seniman <> '-' AND k.nama_seniman <> ''
            GROUP BY k.nama_seniman, p.foto_profil
            ORDER BY k.nama_seniman ASC";
    if ($batas > 0) { $sql .= " LIMIT " . (int)$batas; }

    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) { return false; }
    $like = "%" . $kata . "%";
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $hasil;
}

function cariPameran($koneksi, $kata, $batas = 0) {
    $sql = "SELECT id_pameran, tema, deskripsi, tanggal_mulai, tanggal_selesai, kuota, terjual, gambar,
                (CASE WHEN LOWER(tema) = LOWER(?) THEN 100
                      WHEN tema LIKE ? THEN 80
                      WHEN tema LIKE ? THEN 70
                      WHEN tema LIKE ? THEN 60
                      WHEN deskripsi LIKE ? THEN 30
                      ELSE 0 END)
                + (CASE WHEN CURDATE() BETWEEN tanggal_mulai AND tanggal_selesai THEN 20
                        WHEN tanggal_mulai > CURDATE() THEN 10
                        ELSE 0 END) AS skor
            FROM pameran_artevia
            WHERE tema LIKE ? OR deskripsi LIKE ?
            ORDER BY skor DESC, tanggal_mulai ASC";
    if ($batas > 0) { $sql .= " LIMIT " . (int)$batas; }

    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) { return false; }

    $persis  = $kata;               // sama persis
    $awal    = $kata . "%";         // tema diawali kata
    $awalKat = "% " . $kata . "%";  // salah satu kata di tema diawali kata
    $tengah  = "%" . $kata . "%";   // ada di tengah tema / deskripsi
    mysqli_stmt_bind_param($stmt, "sssssss", $persis, $awal, $awalKat, $tengah, $tengah, $tengah, $tengah);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $hasil;
}

