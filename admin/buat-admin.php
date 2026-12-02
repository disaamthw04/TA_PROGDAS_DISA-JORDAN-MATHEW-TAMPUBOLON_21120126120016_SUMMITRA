<?php
// Jalankan sekali untuk membuat akun admin pertama. Hapus file ini setelah akun dibuat.
require_once '../config/koneksi.php';
$cek=$conn->query("SELECT COUNT(*) AS total FROM admin")->fetch_assoc();
$message='';
if((int)$cek['total']>0){ $message='Akun admin sudah tersedia. Demi keamanan, hapus file buat-admin.php dari folder admin.'; }
elseif($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']??''); $password=$_POST['password']??'';
    if(strlen($username)<4 || strlen($password)<8) $message='Username minimal 4 karakter dan password minimal 8 karakter.';
    else { $hash=password_hash($password,PASSWORD_DEFAULT); $stmt=$conn->prepare("INSERT INTO admin(username,password) VALUES(?,?)"); $stmt->bind_param("ss",$username,$hash); if($stmt->execute()) $message='Admin berhasil dibuat. Hapus file buat-admin.php sekarang, lalu login.'; else $message='Gagal membuat admin.'; }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Buat Admin</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-body"><div class="login-card"><h1>Buat Admin Pertama</h1><?php if($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?><?php if((int)$cek['total']===0): ?><form method="post"><label>Username<input name="username" minlength="4" required></label><label>Password (minimal 8 karakter)<input type="password" name="password" minlength="8" required></label><button class="btn btn-wide">Buat Akun</button></form><?php endif; ?><p><a class="text-link" href="login.php">Ke halaman login</a></p></div></body></html>
