<?php
// layout/form_pameran.php : formulir pameran, dipakai bersama oleh tambah dan edit
// Variabel: $d (isian), $aksi_url, $label_tombol, $id_edit (opsional), $gambar_lama (opsional)
$id_edit     = $id_edit ?? 0;
$gambar_lama = $gambar_lama ?? "";
?>
<form method="POST" action="<?= htmlspecialchars($aksi_url) ?>" enctype="multipart/form-data">
    <?php if ($id_edit): ?>
        <input type="hidden" name="id_pameran" value="<?= (int)$id_edit ?>">
    <?php endif; ?>

    <label for="tema">Tema / Judul Pameran *</label>
    <input type="text" id="tema" name="tema" value="<?= htmlspecialchars($d["tema"]) ?>"
           placeholder="Contoh: PAREIDOLIA : Fragment of Intuition" required>

    <div class="baris-filter">
        <div>
            <label for="tanggal_mulai">Tanggal Mulai *</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?= htmlspecialchars($d["mulai"]) ?>" required>
        </div>
        <div>
            <label for="tanggal_selesai">Tanggal Selesai *</label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="<?= htmlspecialchars($d["selesai"]) ?>" required>
        </div>
    </div>

    <div class="baris-filter">
        <div>
            <label for="kuota">Kuota Tiket *</label>
            <input type="number" id="kuota" name="kuota" min="1" value="<?= htmlspecialchars($d["kuota"]) ?>" placeholder="Contoh: 100" required>
        </div>
        <div>
            <label for="terjual">Tiket Terjual</label>
            <input type="number" id="terjual" name="terjual" min="0" value="<?= htmlspecialchars($d["terjual"]) ?>" placeholder="0">
        </div>
    </div>

    <label for="deskripsi">Deskripsi Pameran *</label>
    <textarea id="deskripsi" name="deskripsi" rows="4" required
              placeholder="Ceritakan tentang pameran ini (10 - 1000 karakter)"><?= htmlspecialchars($d["deskripsi"]) ?></textarea>

    <label for="gambar">Poster / Gambar Pameran (JPG, JPEG, PNG, WEBP, maks. 2 MB)</label>
    <?php if ($gambar_lama): ?>
        <p style="margin:8px 0;">Poster saat ini:<br>
            <img src="uploads/<?= htmlspecialchars($gambar_lama) ?>" alt="Poster saat ini"
                 style="width:120px;height:90px;object-fit:cover;border-radius:4px;">
            <br><small>Pilih file baru hanya jika ingin menggantinya.</small></p>
    <?php endif; ?>
    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

    <button type="submit"><?= htmlspecialchars($label_tombol) ?></button>
    <a href="kelola_pameran.php" style="margin-left:10px;">Batal</a>
</form>
