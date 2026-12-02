<?php require_once 'config/koneksi.php'; $page_title='Cara Sewa | SUMMITRA'; require 'includes/header.php'; ?>
<section class="page-banner"><div class="container"><span class="eyebrow">MUDAH DAN PRAKTIS</span><h1>Cara Sewa</h1><p>Ikuti langkah sederhana berikut untuk mempersiapkan petualanganmu.</p></div></section>
<section class="section container"><div class="steps-grid">
<?php $steps=[['01','Pilih alat pendakian','Temukan perlengkapan yang sesuai melalui katalog SUMMITRA.'],['02','Tentukan tanggal penyewaan','Pilih tanggal mulai dan tanggal pengembalian.'],['03','Isi data penyewa','Masukkan nama dan nomor WhatsApp yang aktif.'],['04','Konfirmasi pesanan','Periksa ringkasan pesanan yang tersimpan.'],['05','Lakukan pembayaran','Tunggu admin menghubungi dan memberikan instruksi pembayaran.'],['06','Ambil perlengkapan','Ambil perlengkapan sesuai kesepakatan dengan admin.'],['07','Kembalikan tepat waktu','Kembalikan semua perlengkapan sesuai tanggal yang disepakati.']];
foreach($steps as $s): ?><div class="step-card"><span><?= $s[0] ?></span><h3><?= e($s[1]) ?></h3><p><?= e($s[2]) ?></p></div><?php endforeach; ?>
</div><div class="center-cta"><a class="btn" href="katalog.php">Mulai Sewa</a></div></section>
<?php require 'includes/footer.php'; ?>
