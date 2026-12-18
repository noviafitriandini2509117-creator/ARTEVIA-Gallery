<?php
// data_pameran.php : daftar pameran dari DATABASE (tabel pameran) -> variabel $daftar_pameran
// Format datanya sama seperti sebelumnya, jadi index.php, pameran.php, dan formulir.php tetap jalan.
if (!isset($koneksi)) {
    require_once __DIR__ . "/service/database.php";
}

if (!function_exists("labelPeriodePameran")) {
    function labelPeriodePameran($mulai, $selesai) {
        $bln = ["", "Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
        $a = strtotime($mulai);
        $b = strtotime($selesai);
        $da = (int)date("j", $a); $ma = (int)date("n", $a); $ya = date("Y", $a);
        $db = (int)date("j", $b); $mb = (int)date("n", $b); $yb = date("Y", $b);
        if ($ya === $yb && $ma === $mb) {
            return $da === $db ? "$da {$bln[$ma]} $ya" : "$da - $db {$bln[$mb]} $yb";
        }
        if ($ya === $yb) {
            return "$da {$bln[$ma]} - $db {$bln[$mb]} $yb";
        }
        return "$da {$bln[$ma]} $ya - $db {$bln[$mb]} $yb";
    }
}

$daftar_pameran = [];
$hasil_pameran  = mysqli_query($koneksi,
    "SELECT id_pameran, tema, deskripsi, tanggal_mulai, tanggal_selesai, kuota, terjual, gambar
     FROM pameran_artevia ORDER BY tanggal_mulai ASC");

if ($hasil_pameran) {
    $nama_bulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli",
                   "Agustus", "September", "Oktober", "November", "Desember"];
    while ($r = mysqli_fetch_assoc($hasil_pameran)) {
        $ada = $r["gambar"] && is_file(__DIR__ . "/uploads/" . basename($r["gambar"]));
        $daftar_pameran[] = [
            "id"        => (int)$r["id_pameran"],
            "bulan"     => $nama_bulan[(int)date("n", strtotime($r["tanggal_mulai"]))] . " " . date("Y", strtotime($r["tanggal_mulai"])),
            "tema"      => $r["tema"],
            "deskripsi" => (string)$r["deskripsi"],
            "gambar"    => $ada ? "uploads/" . $r["gambar"] : "assets/img/gambar_1.jpg",
            "tanggal"   => labelPeriodePameran($r["tanggal_mulai"], $r["tanggal_selesai"]),
            "mulai"     => $r["tanggal_mulai"],
            "selesai"   => $r["tanggal_selesai"],
            "kuota"     => (int)$r["kuota"],
            "terjual"   => (int)$r["terjual"],
        ];
    }
} else {
    // Tabel pameran belum dibuat: pakai data cadangan agar website tidak rusak
    $daftar_pameran = [
        ["id" => 0, "bulan" => "November 2026", "tema" => "PAREIDOLIA : Fragment of Intuition",
         "deskripsi" => "a collaborative art exhibition hosted by Artmeru in Malang in partnership with Surabaya’s Vinautism Art Gallery.",
         "gambar" => "assets/img/gambar_1.jpg", "tanggal" => "20 - 30 Nov 2026",
         "mulai" => "2026-11-20", "selesai" => "2026-11-30", "kuota" => 100, "terjual" => 85],
    ];
}
