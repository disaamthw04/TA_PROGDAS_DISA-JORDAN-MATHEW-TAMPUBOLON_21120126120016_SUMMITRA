<?php
require_once 'config/koneksi.php';

$idProduk = (int) ($_GET['id'] ?? 0);

$query = "SELECT p.*, k.nama_kategori
          FROM produk p
          LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
          WHERE p.id_produk = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $idProduk);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();

if (!$produk) {
    http_response_code(404);
    exit('Produk tidak ditemukan. <a href="katalog.php">Kembali ke katalog</a>');
}

$page_title = $produk['nama_produk'] . ' | SUMMITRA';
require 'includes/header.php';
?>

<section class="section container">
    <a class="text-link" href="katalog.php">← Kembali ke katalog</a>

    <div class="detail-layout">
        <img
            class="detail-image"
            src="<?= e($produk['gambar']) ?>"
            alt="<?= e($produk['nama_produk']) ?>"
        >

        <div class="detail-content">
            <span class="eyebrow green"><?= e($produk['nama_kategori']) ?></span>
            <h1><?= e($produk['nama_produk']) ?></h1>
            <p><?= nl2br(e($produk['deskripsi'])) ?></p>

            <p class="price big">
                <?= rupiah($produk['harga_sewa']) ?>
                <span>/ hari</span>
            </p>

            <p class="stock">
                Stok tersedia:
                <strong><?= (int) $produk['stok'] ?></strong>
            </p>

            <?php if ((int) $produk['stok'] > 0): ?>
                <form class="rental-form" action="proses-sewa.php" method="post">
                    <input
                        type="hidden"
                        name="id_produk"
                        value="<?= (int) $produk['id_produk'] ?>"
                    >

                    <label>
                        Jumlah barang
                        <input
                            type="number"
                            name="jumlah"
                            min="1"
                            max="<?= (int) $produk['stok'] ?>"
                            value="1"
                            required
                        >
                    </label>

                    <div class="form-two">
                        <label>
                            Tanggal mulai sewa
                            <input
                                type="date"
                                name="tanggal_sewa"
                                min="<?= date('Y-m-d') ?>"
                                required
                            >
                        </label>

                        <label>
                            Tanggal pengembalian
                            <input
                                type="date"
                                name="tanggal_kembali"
                                min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                required
                            >
                        </label>
                    </div>

                    <label>
                        Nama lengkap
                        <input type="text" name="nama" maxlength="100" required>
                    </label>

                    <label>
                        Nomor WhatsApp
                        <input
                            type="text"
                            name="no_whatsapp"
                            maxlength="20"
                            placeholder="08xxxxxxxxxx"
                            required
                        >
                    </label>

                    <label>
                        Email (opsional)
                        <input type="email" name="email" maxlength="100">
                    </label>

                    <label>
                        Alamat (opsional)
                        <textarea name="alamat" rows="2"></textarea>
                    </label>

                    <button class="btn btn-wide" type="submit">Sewa Sekarang</button>
                    <small class="muted">
                        Total biaya akan dihitung dan ditampilkan setelah pesanan dikirim.
                    </small>
                </form>
            <?php else: ?>
                <p class="out-stock">Maaf, stok sedang habis.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
