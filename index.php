<?php
require_once 'config/koneksi.php';
$page_title = 'SUMMITRA | Teman Petualangan Outdoor';
require 'includes/header.php';
$produk = $conn->query("SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori=k.id_kategori ORDER BY p.id_produk DESC LIMIT 4");
?>
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <span class="eyebrow">SEWA ALAT OUTDOOR • MULAI PETUALANGANMU</span>
        <h1>Temukan Perlengkapan Terbaik untuk Petualanganmu</h1>
        <p>Jelajahi alam dengan lebih nyaman. Sewa perlengkapan pendakian berkualitas tanpa harus membeli semuanya.</p>
        <a class="btn" href="katalog.php">Jelajahi Katalog <span>→</span></a>
    </div>
</section>
<section class="section container">
    <div class="section-heading"><div><span class="eyebrow green">PILIH SESUAI KEBUTUHAN</span><h2>Kategori Perlengkapan</h2></div><a class="text-link" href="katalog.php">Lihat semua →</a></div>
    <div class="category-grid">
        <?php
        $cats = ['Tas Carrier'=>'🎒','Tenda'=>'⛺','Sleeping Bag'=>'🛌','Sepatu Gunung'=>'🥾','Kompor Portable'=>'🔥','Matras'=>'🧭','Headlamp'=>'🔦','Trekking Pole'=>'🥾'];
        foreach ($cats as $cat=>$emoji): ?>
        <a class="category-card" href="katalog.php?kategori=<?= urlencode($cat) ?>"><span><?= $emoji ?></span><strong><?= e($cat) ?></strong></a>
        <?php endforeach; ?>
    </div>
</section>
<section class="section soft">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow green">PILIHAN SUMMITRA</span><h2>Produk Unggulan</h2><p>Perlengkapan untuk menemani langkahmu di alam terbuka.</p></div><a class="text-link" href="katalog.php">Semua produk →</a></div>
        <div class="product-grid">
        <?php if ($produk && $produk->num_rows): while($p=$produk->fetch_assoc()): ?>
            <article class="product-card">
                <img src="<?= e($p['gambar']) ?>" alt="<?= e($p['nama_produk']) ?>">
                <div class="product-info"><small><?= e($p['nama_kategori']) ?></small><h3><?= e($p['nama_produk']) ?></h3><p class="price"><?= rupiah($p['harga_sewa']) ?> <span>/ hari</span></p><a class="btn btn-outline" href="detail.php?id=<?= (int)$p['id_produk'] ?>">Lihat Detail</a></div>
            </article>
        <?php endwhile; else: ?><p>Belum ada produk. Silakan tambahkan melalui dashboard admin.</p><?php endif; ?>
        </div>
    </div>
</section>
<section class="section container">
    <div class="section-heading centered"><span class="eyebrow green">KENAPA SUMMITRA?</span><h2>Petualangan Lebih Praktis</h2><p>Kami membantu persiapan pendakian jadi lebih mudah dan terjangkau.</p></div>
    <div class="benefit-grid">
        <div class="benefit"><span>✓</span><h3>Harga Terjangkau</h3><p>Sewa sesuai kebutuhan dan durasi perjalananmu.</p></div>
        <div class="benefit"><span>♧</span><h3>Perlengkapan Terawat</h3><p>Peralatan diperiksa agar siap menemani petualangan.</p></div>
        <div class="benefit"><span>♡</span><h3>Proses Mudah</h3><p>Pilih produk, tentukan tanggal, lalu kirim pesanan.</p></div>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
