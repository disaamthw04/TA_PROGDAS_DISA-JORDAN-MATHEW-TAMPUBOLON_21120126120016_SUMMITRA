<?php
require_once 'config/koneksi.php';

$page_title = 'Katalog Perlengkapan | SUMMITRA';
$keyword = trim($_GET['q'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');

$sql = "SELECT p.*, k.nama_kategori
        FROM produk p
        LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
        WHERE 1 = 1";

$params = [];
$types = '';

if ($keyword !== '') {
    $sql .= ' AND (p.nama_produk LIKE ? OR p.deskripsi LIKE ?)';
    $likeKeyword = '%' . $keyword . '%';
    $params[] = $likeKeyword;
    $params[] = $likeKeyword;
    $types .= 'ss';
}

if ($kategori !== '') {
    $sql .= ' AND k.nama_kategori = ?';
    $params[] = $kategori;
    $types .= 's';
}

$sql .= ' ORDER BY p.nama_produk';
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$produk = $stmt->get_result();
$kategoriList = $conn->query(
    'SELECT nama_kategori FROM kategori ORDER BY nama_kategori'
);

require 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="eyebrow">PERLENGKAPAN PILIHAN</span>
        <h1>Katalog Outdoor</h1>
        <p>Temukan alat yang tepat untuk rencana perjalananmu.</p>
    </div>
</section>

<section class="section container">
    <form class="filter-bar" method="get">
        <input
            type="search"
            name="q"
            placeholder="Cari nama perlengkapan..."
            value="<?= e($keyword) ?>"
        >

        <select name="kategori">
            <option value="">Semua kategori</option>
            <?php while ($category = $kategoriList->fetch_assoc()): ?>
                <option
                    value="<?= e($category['nama_kategori']) ?>"
                    <?= $kategori === $category['nama_kategori'] ? 'selected' : '' ?>
                >
                    <?= e($category['nama_kategori']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button class="btn" type="submit">Cari Produk</button>
        <a class="btn btn-light" href="katalog.php">Reset</a>
    </form>

    <div class="product-grid">
        <?php if ($produk->num_rows > 0): ?>
            <?php while ($item = $produk->fetch_assoc()): ?>
                <article class="product-card">
                    <img
                        src="<?= e($item['gambar']) ?>"
                        alt="<?= e($item['nama_produk']) ?>"
                    >

                    <div class="product-info">
                        <small><?= e($item['nama_kategori']) ?></small>
                        <h3><?= e($item['nama_produk']) ?></h3>
                        <p><?= e(mb_strimwidth($item['deskripsi'], 0, 90, '...')) ?></p>
                        <p class="stock">
                            Stok tersedia: <?= (int) $item['stok'] ?>
                        </p>
                        <p class="price">
                            <?= rupiah($item['harga_sewa']) ?>
                            <span>/ hari</span>
                        </p>

                        <div class="card-actions">
                            <a
                                class="btn btn-outline"
                                href="detail.php?id=<?= (int) $item['id_produk'] ?>"
                            >
                                Detail
                            </a>

                            <?php if ((int) $item['stok'] > 0): ?>
                                <a
                                    class="btn"
                                    href="detail.php?id=<?= (int) $item['id_produk'] ?>"
                                >
                                    Sewa
                                </a>
                            <?php else: ?>
                                <span class="out-stock">Stok habis</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                Produk tidak ditemukan. Coba kata kunci atau kategori lain.
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
