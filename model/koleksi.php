<?php
// model/koleksi.php : MODEL - seluruh akses data tabel daftar_koleksi

// Mencari / mengambil koleksi (terbaru di atas).
// $kata : judul karya, nama seniman, kategori, atau tahun | $kategori, $tahun : filter tambahan
function cariKoleksi($koneksi, $kata = "", $kategori = "", $tahun = "") {
    $sql = "SELECT id_koleksi, nomor_inventaris, judul_koleksi, nama_seniman, medium_teknik,
                   tahun_perolehan, kategori_koleksi, ruang_pamer, deskripsi_kuratorial,
                   gambar_cover, tanggal_masuk
            FROM daftar_koleksi WHERE 1=1";
    $tipe = "";
    $params = [];

    if ($kata !== "") {
        $sql .= " AND (judul_koleksi LIKE ? OR nama_seniman LIKE ? OR kategori_koleksi LIKE ?
                       OR CAST(tahun_perolehan AS CHAR) LIKE ?)";
        $like = "%" . $kata . "%";
        $tipe .= "ssss";
        array_push($params, $like, $like, $like, $like);
    }
    if ($kategori !== "") {
        $sql .= " AND kategori_koleksi = ?";
        $tipe .= "s";
        $params[] = $kategori;
    }
    if ($tahun !== "") {
        $sql .= " AND tahun_perolehan = ?";
        $tipe .= "i";
        $params[] = (int)$tahun;
    }
    $sql .= " ORDER BY id_koleksi DESC";

    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) { return false; }
    if ($tipe !== "") {
        mysqli_stmt_bind_param($stmt, $tipe, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $hasil;
}

// Beberapa koleksi terbaru (untuk beranda)
function ambilTerbaru($koneksi, $jumlah = 3) {
    $stmt = mysqli_prepare($koneksi,
        "SELECT id_koleksi, judul_koleksi, nama_seniman, tahun_perolehan, kategori_koleksi,
                deskripsi_kuratorial, gambar_cover
         FROM daftar_koleksi ORDER BY id_koleksi DESC LIMIT ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "i", $jumlah);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $hasil;
}

// Daftar seniman + jumlah karya + salah satu gambar karyanya
// Daftar seniman + jumlah karya + foto profil (foto = profil asli, gambar = profil atau sampul karya)
function ambilDaftarSeniman($koneksi, $batas = 0) {
    $sql = "SELECT k.nama_seniman, COUNT(*) AS jumlah,
                   p.foto_profil AS foto,
                   COALESCE(p.foto_profil, MAX(k.gambar_cover)) AS gambar
            FROM daftar_koleksi k
            LEFT JOIN profil_seniman p ON p.nama_seniman = k.nama_seniman
            WHERE k.nama_seniman <> '-' AND k.nama_seniman <> ''
            GROUP BY k.nama_seniman, p.foto_profil
            ORDER BY k.nama_seniman ASC";
    if ($batas > 0) { $sql .= " LIMIT " . (int)$batas; }
    return mysqli_query($koneksi, $sql);
}

// Semua karya milik satu seniman
function ambilKaryaSeniman($koneksi, $nama) {
    $stmt = mysqli_prepare($koneksi,
        "SELECT id_koleksi, judul_koleksi, tahun_perolehan, kategori_koleksi, gambar_cover
         FROM daftar_koleksi WHERE nama_seniman = ? ORDER BY tahun_perolehan DESC, id_koleksi DESC");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "s", $nama);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $hasil;
}

function ambilFotoSeniman($koneksi, $nama) {
    $foto = null;
    $stmt = mysqli_prepare($koneksi, "SELECT foto_profil FROM profil_seniman WHERE nama_seniman = ?");
    if (!$stmt) { return null; }
    mysqli_stmt_bind_param($stmt, "s", $nama);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $foto);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $foto;
}

// Simpan / ganti foto profil seniman (file foto lama ikut dihapus)
function simpanFotoSeniman($koneksi, $nama, $foto) {
    $lama = ambilFotoSeniman($koneksi, $nama);
    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO profil_seniman (nama_seniman, foto_profil) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE foto_profil = VALUES(foto_profil)");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "ss", $nama, $foto);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok && $lama && $lama !== $foto) { hapusFileGambar($lama); }
    return $ok;
}
function ambilSatuKoleksi($koneksi, $id) {
    $data = null;
    $stmt = mysqli_prepare($koneksi,
        "SELECT id_koleksi, nomor_inventaris, judul_koleksi, nama_seniman, medium_teknik,
                tahun_perolehan, kategori_koleksi, ruang_pamer, deskripsi_kuratorial,
                gambar_cover, tanggal_masuk
         FROM daftar_koleksi WHERE id_koleksi = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res  = mysqli_stmt_get_result($stmt);
        $data = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
    }
    return $data;
}

// Menambah koleksi. $d = hasil ambilInputKoleksi(). Mengembalikan "ok", "duplikat", atau "gagal"
function tambahKoleksi($koneksi, $d, $gambar) {
    $sql  = "INSERT INTO daftar_koleksi
                (nomor_inventaris, judul_koleksi, nama_seniman, medium_teknik,
                 tahun_perolehan, kategori_koleksi, ruang_pamer, deskripsi_kuratorial, gambar_cover)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) { return "gagal"; }

    $nomor = $d["nomor"]; $judul = $d["judul"]; $seniman = $d["seniman"];
    $medium = ($d["medium"] === "") ? null : $d["medium"];
    $tahun  = ($d["tahun"] === "") ? null : (int)$d["tahun"];
    $kat = $d["kategori"]; $ruang = $d["ruang"];
    $desk = ($d["deskripsi"] === "") ? null : $d["deskripsi"];

    mysqli_stmt_bind_param($stmt, "ssssissss",
        $nomor, $judul, $seniman, $medium, $tahun, $kat, $ruang, $desk, $gambar);
    $berhasil = mysqli_stmt_execute($stmt);
    $kode     = mysqli_stmt_errno($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil) { return "ok"; }
    return ($kode == 1062) ? "duplikat" : "gagal";   // 1062 = nomor inventaris kembar
}

// Mengubah koleksi. $gambar = nama file baru, atau null untuk mempertahankan gambar lama
function ubahKoleksi($koneksi, $id, $d, $gambar = null) {
    $nomor = $d["nomor"]; $judul = $d["judul"]; $seniman = $d["seniman"];
    $medium = ($d["medium"] === "") ? null : $d["medium"];
    $tahun  = ($d["tahun"] === "") ? null : (int)$d["tahun"];
    $kat = $d["kategori"]; $ruang = $d["ruang"];
    $desk = ($d["deskripsi"] === "") ? null : $d["deskripsi"];

    if ($gambar !== null) {
        $sql  = "UPDATE daftar_koleksi
                 SET nomor_inventaris=?, judul_koleksi=?, nama_seniman=?, medium_teknik=?,
                     tahun_perolehan=?, kategori_koleksi=?, ruang_pamer=?, deskripsi_kuratorial=?, gambar_cover=?
                 WHERE id_koleksi=?";
        $stmt = mysqli_prepare($koneksi, $sql);
        if (!$stmt) { return "gagal"; }
        mysqli_stmt_bind_param($stmt, "ssssissssi",
            $nomor, $judul, $seniman, $medium, $tahun, $kat, $ruang, $desk, $gambar, $id);
    } else {
        $sql  = "UPDATE daftar_koleksi
                 SET nomor_inventaris=?, judul_koleksi=?, nama_seniman=?, medium_teknik=?,
                     tahun_perolehan=?, kategori_koleksi=?, ruang_pamer=?, deskripsi_kuratorial=?
                 WHERE id_koleksi=?";
        $stmt = mysqli_prepare($koneksi, $sql);
        if (!$stmt) { return "gagal"; }
        mysqli_stmt_bind_param($stmt, "ssssisssi",
            $nomor, $judul, $seniman, $medium, $tahun, $kat, $ruang, $desk, $id);
    }
    $berhasil = mysqli_stmt_execute($stmt);
    $kode     = mysqli_stmt_errno($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil) { return "ok"; }
    return ($kode == 1062) ? "duplikat" : "gagal";
}

function ambilGambarKoleksi($koneksi, $id) {
    $gambar = null;
    $stmt = mysqli_prepare($koneksi, "SELECT gambar_cover FROM daftar_koleksi WHERE id_koleksi = ?");
    if (!$stmt) { return null; }
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $gambar);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $gambar;
}

function hapusKoleksi($koneksi, $id) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM daftar_koleksi WHERE id_koleksi = ?");
    if (!$stmt) { return false; }
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $terhapus = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $terhapus > 0;
}
