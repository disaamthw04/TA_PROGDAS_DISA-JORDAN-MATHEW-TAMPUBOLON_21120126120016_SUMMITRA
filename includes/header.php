<?php
$page_title = $page_title ?? 'SUMMITRA – Sewa Alat Outdoor';
$base_path = $base_path ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= $base_path ?>index.php">
            <img src="<?= $base_path ?>assets/images/logo-summitra.jpg" alt="Logo SUMMITRA">
        </a>
        <button class="nav-toggle" type="button" aria-label="Buka navigasi" onclick="document.querySelector('.nav-links').classList.toggle('show')">☰</button>
        <nav class="nav-links">
            <a href="<?= $base_path ?>index.php">Beranda</a>
            <a href="<?= $base_path ?>katalog.php">Katalog</a>
            <a href="<?= $base_path ?>cara-sewa.php">Cara Sewa</a>
            <a href="<?= $base_path ?>tentang.php">Tentang Kami</a>
            <a href="<?= $base_path ?>kontak.php">Kontak</a>
            <a class="btn btn-small" href="<?= $base_path ?>admin/login.php">Login Admin</a>
        </nav>
    </div>
</header>
<main>
