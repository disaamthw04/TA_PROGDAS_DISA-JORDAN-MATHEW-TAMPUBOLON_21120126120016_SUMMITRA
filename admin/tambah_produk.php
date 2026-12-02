<?php
require_once '../config/koneksi.php';
admin_login_required();

$error = '';
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_produk'] ?? '');
    $kategori = (int) ($_POST['id_kategori'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga = (int) ($_POST['harga_sewa'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);
    $gambar = trim($_POST['gambar'] ?? '');

    // Jika admin memilih file, gunakan hasil upload sebagai gambar produk.
    if (!empty($_FILES['file_gambar']['name'])) {
        $uploadedImage = upload_gambar_produk($_FILES['file_gambar'], $error);

        if ($uploadedImage !== false) {
            $gambar = $uploadedImage;
        }
    }

    if (
        $error === '' &&
        $nama !== '' &&
        $kategori > 0 &&
        $deskripsi !== '' &&
        $harga > 0 &&
        $stok >= 0 &&
        $gambar !== ''
    ) {
        $query = "INSERT INTO produk
                    (id_kategori, nama_produk, deskripsi, harga_sewa, stok, gambar)
                  VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        $stmt->bind_param(
            'issiis',
            $kategori,
            $nama,
            $deskripsi,
            $harga,
            $stok,
            $gambar
        );

        if ($stmt->execute()) {
            redirect('produk.php');
        }

        $error = 'Produk gagal disimpan ke database.';
    } elseif ($error === '') {
        $error = 'Lengkapi semua data produk dan pilih gambar.';
    }

    // Menampilkan kembali data yang sudah diisi jika validasi gagal.
    $data = $_POST;
    $data['gambar'] = $gambar;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | SUMMITRA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <img src="../assets/images/logo-summitra.jpg" alt="Logo SUMMITRA">
            <a href="dashboard.php">Dashboard</a>
            <a class="active" href="produk.php">Kelola Produk</a>
            <a href="pesanan.php">Kelola Pesanan</a>
            <a href="logout.php">Logout</a>
        </aside>

        <main class="admin-main">
            <h1>Tambah Produk</h1>

            <section class="admin-panel">
                <?php if ($error !== ''): ?>
                    <div class="notice error"><?= e($error) ?></div>
                <?php endif; ?>

                <?php require 'form_produk.php'; ?>
            </section>
        </main>
    </div>
</body>
</html>
