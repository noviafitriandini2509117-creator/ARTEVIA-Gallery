<?php
// layout/form_koleksi.php : formulir koleksi yang dipakai bersama oleh tambah dan edit
// Variabel yang dibutuhkan: $d (nilai isian), $aksi_url, $label_tombol, $id_edit (opsional), $gambar_lama (opsional)
$id_edit     = $id_edit ?? 0;
$gambar_lama = $gambar_lama ?? "";
$id_edit           = $id_edit ?? 0;
$gambar_lama       = $gambar_lama ?? "";
$foto_seniman_lama = $foto_seniman_lama ?? "";
?>
<form method="POST" action="<?= htmlspecialchars($aksi_url) ?>" enctype="multipart/form-data">
    <?php if ($id_edit): ?>
        <input type="hidden" name="id_koleksi" value="<?= (int)$id_edit ?>">
    <?php endif; ?>

    <label for="nomor_inventaris">No. Inventaris *</label>
    <input type="text" id="nomor_inventaris" name="nomor_inventaris"
           value="<?= htmlspecialchars($d["nomor"]) ?>" placeholder="Contoh: ART-LKS-2026-004" required>

    <label for="judul_koleksi">Judul Karya *</label>
    <input type="text" id="judul_koleksi" name="judul_koleksi"
           value="<?= htmlspecialchars($d["judul"]) ?>" placeholder="Contoh: Starry Night" required>

    <label for="nama_seniman">Seniman *</label>
    <input type="text" id="nama_seniman" name="nama_seniman"
           value="<?= htmlspecialchars($d["seniman"]) ?>" placeholder="Contoh: Vincent van Gogh" required>

    <label for="tahun_perolehan">Tahun</label>
    <input type="number" id="tahun_perolehan" name="tahun_perolehan"
           value="<?= htmlspecialchars($d["tahun"]) ?>" placeholder="Contoh: 2026">

    <label for="kategori_koleksi">Kategori *</label>
    <select id="kategori_koleksi" name="kategori_koleksi" required>
        <option value="">-- Pilih kategori --</option>
        <?php foreach (daftarKategori() as $k): ?>
            <option value="<?= $k ?>" <?= $d["kategori"] === $k ? "selected" : "" ?>><?= $k ?></option>
        <?php endforeach; ?>
    </select>

    <label for="deskripsi_kuratorial">Deskripsi Kuratorial</label>
    <textarea id="deskripsi_kuratorial" name="deskripsi_kuratorial" rows="4"
              style="width:100%;padding:9px;margin-top:4px;border:1px solid #bbb;border-radius:4px;font-family:inherit;"
              placeholder="Catatan kurator tentang karya ini (maks. 1000 karakter)"><?= htmlspecialchars($d["deskripsi"]) ?></textarea>

    <label for="gambar_cover">Gambar Sampul / Ilustrasi (JPG, PNG, WEBP, maks. 2 MB)</label>
    <?php if ($gambar_lama): ?>
        <p style="margin:6px 0;">Gambar saat ini:<br>
            <img src="uploads/<?= htmlspecialchars($gambar_lama) ?>" alt="Cover saat ini"
                 style="width:90px;height:90px;object-fit:cover;border-radius:4px;">
            <br><small>Pilih file baru hanya jika ingin menggantinya.</small></p>
    <?php endif; ?>
    <input type="file" id="gambar_cover" name="gambar_cover" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

    <label for="foto_seniman">Foto Profil Seniman (opsional; JPG, JPEG, PNG, WEBP, maks. 2 MB)</label>
    <?php if ($foto_seniman_lama): ?>
        <p style="margin:8px 0;">Foto saat ini:<br>
            <img src="uploads/<?= htmlspecialchars($foto_seniman_lama) ?>" alt="Foto seniman"
                 style="width:90px;height:90px;object-fit:cover;border-radius:50%;">
            <br><small>Pilih file baru hanya jika ingin menggantinya.</small></p>
    <?php endif; ?>
    <input type="file" id="foto_seniman" name="foto_seniman" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

    <button type="submit"><?= htmlspecialchars($label_tombol) ?></button>
    <a href="katalog.php" style="margin-left:10px;">Batal</a>
</form>
