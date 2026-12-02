<?php
// Konfigurasi koneksi database SUMMITRA
$host = "localhost";
$user = "root";
$pass = "";
$db   = "summitra_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . htmlspecialchars($conn->connect_error));
}
$conn->set_charset("utf8mb4");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function rupiah($angka) {
    return 'Rp' . number_format((float)$angka, 0, ',', '.');
}
function redirect($url) {
    header("Location: $url");
    exit;
}
function admin_login_required() {
    if (empty($_SESSION['admin_id'])) {
        redirect('login.php');
    }
}


/**
 * Menyimpan foto produk ke folder assets/images/produk.
 * Mengembalikan path relatif jika berhasil, atau false jika gagal.
 */
function upload_gambar_produk(array $file, string &$error = '')
{
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    $maxSize = 2 * 1024 * 1024; // 2 MB

    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        $error = 'File gambar gagal diunggah.';
        return false;
    }

    if ($file['size'] > $maxSize) {
        $error = 'Ukuran gambar maksimal 2 MB.';
        return false;
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        $error = 'Format gambar harus JPG, JPEG, PNG, atau WEBP.';
        return false;
    }

    // Periksa MIME type agar file bukan sekadar gambar yang diganti ekstensi.
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    $allowedMimeTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (!in_array($mimeType, $allowedMimeTypes, true)) {
        $error = 'Isi file bukan gambar yang didukung.';
        return false;
    }

    $uploadDirectory = dirname(__DIR__) . '/assets/images/produk/';

    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0755, true);
    }

    $fileName = 'produk_' . bin2hex(random_bytes(8)) . '.' . $extension;
    $destination = $uploadDirectory . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $error = 'Gambar tidak berhasil dipindahkan ke folder penyimpanan.';
        return false;
    }

    return 'assets/images/produk/' . $fileName;
}
