<?php
require_once '../config/koneksi.php';
admin_login_required();

$id = (int) ($_GET['id'] ?? 0);
$error = '';

// Ambil data produk yang akan diedit.
$stmt = $conn->prepare('SELECT * FROM produk WHERE id_produk = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    http_response_code(404);
    exit('Produk tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_produk'] ?? '');
    $kategori = (int) ($_POST['id_kategori'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga = (int) ($_POST['harga_sewa'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);

    // Pertahankan gambar lama jika admin tidak memilih gambar baru.
    $gambar = $data['gambar'];
    $gambarUrl = trim($_POST['gambar'] ?? '');

    if ($gambarUrl !== '') {
        $gambar = $gambarUrl;
    }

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
        $query = "UPDATE produk
                  SET id_kategori = ?,
                      nama_produk = ?,
                      deskripsi = ?,
                      harga_sewa = ?,
                      stok = ?,
                      gambar = ?
                  WHERE id_produk = ?";

        $stmt = $conn->prepare($query);
        $stmt->bind_param(
            'issiisi',
            $kategori,
            $nama,
            $deskripsi,
            $harga,
            $stok,
            $gambar,
            $id
        );

        if ($stmt->execute()) {
            redirect('produk.php');
        }

        $error = 'Perubahan produk gagal disimpan.';
    } elseif ($error === '') {
        $error = 'Periksa kembali data produk.';
    }

    // Isi ulang formulir dengan data terakhir yang dikirim.
    $data = array_merge($data, $_POST);
    $data['gambar'] = $gambar;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | SUMMITRA</title>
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
            <h1>Edit Produk</h1>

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
