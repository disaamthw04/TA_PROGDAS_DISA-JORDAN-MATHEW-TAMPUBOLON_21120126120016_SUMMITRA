<?php
require_once 'config/koneksi.php';

// Halaman ini hanya boleh diakses melalui formulir POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('katalog.php');
}

$idProduk = (int) ($_POST['id_produk'] ?? 0);
$jumlah = (int) ($_POST['jumlah'] ?? 0);
$tanggalMulai = $_POST['tanggal_sewa'] ?? '';
$tanggalKembali = $_POST['tanggal_kembali'] ?? '';
$nama = trim($_POST['nama'] ?? '');
$whatsapp = trim($_POST['no_whatsapp'] ?? '');
$email = trim($_POST['email'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$errors = [];

// Validasi data pelanggan dan jumlah barang.
if ($jumlah < 1) {
    $errors[] = 'Jumlah barang minimal 1.';
}

if ($nama === '' || mb_strlen($nama) > 100) {
    $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
}

if ($whatsapp === '' || !preg_match('/^[0-9+\-\s]{8,20}$/', $whatsapp)) {
    $errors[] = 'Nomor WhatsApp tidak valid.';
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Format email tidak valid.';
}

// Validasi tanggal penyewaan.
$tanggal1 = DateTime::createFromFormat('Y-m-d', $tanggalMulai);
$tanggal2 = DateTime::createFromFormat('Y-m-d', $tanggalKembali);

if (!$tanggal1 || !$tanggal2 || $tanggal2 <= $tanggal1) {
    $errors[] = 'Tanggal pengembalian harus setelah tanggal mulai sewa.';
}

if ($tanggal1 && $tanggal1 < new DateTime('today')) {
    $errors[] = 'Tanggal sewa tidak boleh di masa lalu.';
}

// Ambil data produk dari database.
$stmt = $conn->prepare(
    'SELECT nama_produk, harga_sewa, stok
     FROM produk
     WHERE id_produk = ?'
);
$stmt->bind_param('i', $idProduk);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();

if (!$produk) {
    $errors[] = 'Produk tidak ditemukan.';
} elseif ($jumlah > (int) $produk['stok']) {
    $errors[] = 'Jumlah melebihi stok yang tersedia.';
}

// Tampilkan pesan jika terdapat data yang tidak valid.
if (!empty($errors)) {
    $page_title = 'Pesanan Tidak Dapat Diproses | SUMMITRA';
    require 'includes/header.php';
    ?>
    <section class="section container">
        <div class="notice error">
            <h2>Periksa kembali pesanan</h2>
            <ul>
                <?php foreach ($errors as $errorMessage): ?>
                    <li><?= e($errorMessage) ?></li>
                <?php endforeach; ?>
            </ul>
            <a class="btn" href="detail.php?id=<?= $idProduk ?>">Kembali</a>
        </div>
    </section>
    <?php
    require 'includes/footer.php';
    exit;
}

// Hitung durasi dan total biaya sewa.
$jumlahHari = (int) $tanggal1->diff($tanggal2)->days;
$totalHarga = (int) $produk['harga_sewa'] * $jumlahHari * $jumlah;

// Simpan data pelanggan dan transaksi secara bersamaan.
$conn->begin_transaction();

try {
    $stmt = $conn->prepare(
        'INSERT INTO pelanggan (nama, no_whatsapp, email, alamat)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->bind_param('ssss', $nama, $whatsapp, $email, $alamat);
    $stmt->execute();

    $idPelanggan = $conn->insert_id;
    $status = 'Menunggu Konfirmasi';

    $stmt = $conn->prepare(
        'INSERT INTO penyewaan
            (id_pelanggan, tanggal_sewa, tanggal_kembali, total_harga, status)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->bind_param(
        'issis',
        $idPelanggan,
        $tanggalMulai,
        $tanggalKembali,
        $totalHarga,
        $status
    );
    $stmt->execute();

    $idPenyewaan = $conn->insert_id;
    $subtotal = $totalHarga;

    $stmt = $conn->prepare(
        'INSERT INTO detail_penyewaan
            (id_penyewaan, id_produk, jumlah, subtotal)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->bind_param(
        'iiii',
        $idPenyewaan,
        $idProduk,
        $jumlah,
        $subtotal
    );
    $stmt->execute();

    $conn->commit();
} catch (Throwable $exception) {
    $conn->rollback();
    exit('Pesanan gagal disimpan. Silakan coba kembali.');
}

$page_title = 'Pesanan Berhasil | SUMMITRA';
require 'includes/header.php';
?>

<section class="section container">
    <div class="success-panel">
        <div class="success-icon">✓</div>
        <span class="eyebrow green">PESANAN TERCATAT</span>
        <h1>Terima kasih, <?= e($nama) ?>!</h1>
        <p>Pesananmu berhasil disimpan dan sedang menunggu konfirmasi admin.</p>

        <div class="receipt">
            <h3>Ringkasan Pesanan #<?= (int) $idPenyewaan ?></h3>
            <p>Produk: <strong><?= e($produk['nama_produk']) ?></strong></p>
            <p>Jumlah: <?= $jumlah ?> unit</p>
            <p>
                Periode: <?= e($tanggalMulai) ?> sampai
                <?= e($tanggalKembali) ?> (<?= $jumlahHari ?> hari)
            </p>
            <p>Harga per hari: <?= rupiah($produk['harga_sewa']) ?></p>
            <hr>
            <p class="price big">Total: <?= rupiah($totalHarga) ?></p>
            <p>Status: <span class="status"><?= e($status) ?></span></p>
        </div>

        <p>
            Admin akan menghubungi nomor WhatsApp yang kamu cantumkan
            untuk konfirmasi dan instruksi pembayaran.
        </p>
        <a class="btn" href="katalog.php">Kembali ke Katalog</a>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
