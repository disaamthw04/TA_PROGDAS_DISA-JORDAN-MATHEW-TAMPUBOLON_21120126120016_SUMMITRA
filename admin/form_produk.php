<?php
// Formulir ini digunakan bersama oleh halaman tambah dan edit produk.
$categories = $conn->query(
    'SELECT * FROM kategori ORDER BY nama_kategori'
);
?>

<form class="admin-form" method="post" enctype="multipart/form-data">
    <label>
        Nama produk
        <input
            type="text"
            name="nama_produk"
            maxlength="120"
            value="<?= e($data['nama_produk'] ?? '') ?>"
            required
        >
    </label>

    <label>
        Kategori
        <select name="id_kategori" required>
            <option value="">Pilih kategori</option>

            <?php while ($category = $categories->fetch_assoc()): ?>
                <option
                    value="<?= (int) $category['id_kategori'] ?>"
                    <?= (int) ($data['id_kategori'] ?? 0) === (int) $category['id_kategori'] ? 'selected' : '' ?>
                >
                    <?= e($category['nama_kategori']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </label>

    <label>
        Deskripsi
        <textarea name="deskripsi" rows="4" required><?= e($data['deskripsi'] ?? '') ?></textarea>
    </label>

    <div class="form-two">
        <label>
            Harga sewa per hari (Rp)
            <input
                type="number"
                name="harga_sewa"
                min="1"
                value="<?= e($data['harga_sewa'] ?? '') ?>"
                required
            >
        </label>

        <label>
            Stok
            <input
                type="number"
                name="stok"
                min="0"
                value="<?= e($data['stok'] ?? 0) ?>"
                required
            >
        </label>
    </div>

    <label>
        URL gambar (opsional)
        <input
            type="url"
            name="gambar"
            value="<?= e($data['gambar'] ?? '') ?>"
            placeholder="https://contoh.com/gambar.jpg"
        >
    </label>

    <label>
        Unggah gambar dari komputer
        <input
            type="file"
            name="file_gambar"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
        >
        <small>Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.</small>
    </label>

    <?php if (!empty($data['gambar'])): ?>
        <div>
            <p>Gambar saat ini:</p>
            <img
                class="form-preview"
                src="../<?= e($data['gambar']) ?>"
                alt="Preview gambar produk"
            >
        </div>
    <?php endif; ?>

    <div class="form-actions">
        <button class="btn" type="submit">Simpan Produk</button>
        <a class="btn btn-light" href="produk.php">Batal</a>
    </div>
</form>
