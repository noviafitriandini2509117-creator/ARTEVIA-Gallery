<?php
// cari_ajax.php : saran pencarian (JSON) untuk kolom search di navigasi: koleksi + seniman + pameran
require __DIR__ . "/service/auth.php";
require __DIR__ . "/service/database.php";
require __DIR__ . "/service/helper.php";
require __DIR__ . "/model/koleksi.php";
require __DIR__ . "/model/pencarian.php";

header("Content-Type: application/json; charset=utf-8");

$kata = trim(strip_tags($_GET["q"] ?? ""));
$data = ["koleksi" => [], "seniman" => [], "pameran" => []];

if ($kata !== "") {
    $r = cariKoleksi($koneksi, $kata);
    if ($r) {
        while ($k = mysqli_fetch_assoc($r)) {
            $data["koleksi"][] = [
                "judul" => $k["judul_koleksi"],
                "sub"   => $k["nama_seniman"] . ($k["tahun_perolehan"] !== null ? " · " . $k["tahun_perolehan"] : ""),
                "href"  => "detail_koleksi.php?id=" . (int)$k["id_koleksi"],
            ];
            if (count($data["koleksi"]) >= 4) { break; }
        }
    }

    $r = cariSeniman($koneksi, $kata, 4);
    if ($r) {
        while ($s = mysqli_fetch_assoc($r)) {
            $data["seniman"][] = [
                "judul" => $s["nama_seniman"],
                "sub"   => (int)$s["jumlah"] . " karya",
                "href"  => "detail_seniman.php?nama=" . urlencode($s["nama_seniman"]),            ];
        }
    }

    $r = cariPameran($koneksi, $kata, 4);
    if ($r) {
        $hari_ini = date("Y-m-d");
        while ($p = mysqli_fetch_assoc($r)) {
            if ($hari_ini >= $p["tanggal_mulai"] && $hari_ini <= $p["tanggal_selesai"]) { $st = "Sedang berlangsung"; }
            elseif ($p["tanggal_mulai"] > $hari_ini)                                    { $st = "Akan datang"; }
            else                                                                        { $st = "Berakhir"; }

            $data["pameran"][] = [
                "judul" => $p["tema"],
                "sub"   => $st . " · " . date("d M Y", strtotime($p["tanggal_mulai"])) . " - " . date("d M Y", strtotime($p["tanggal_selesai"])),
                "href"  => "pameran.php",
            ];
        }
    }    if ($r) {
        while ($p = mysqli_fetch_assoc($r)) {
            $data["pameran"][] = [
                "judul" => $p["tema"],
                "sub"   => date("d M Y", strtotime($p["tanggal_mulai"])) . " - " . date("d M Y", strtotime($p["tanggal_selesai"])),
                "href"  => "pameran.php",
            ];
        }
    }
}
echo json_encode($data, JSON_UNESCAPED_UNICODE);