<?php
require_once '../config/koneksi.php';
if(!empty($_SESSION['admin_id'])) redirect('dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']??''); $password=$_POST['password']??'';
    $stmt=$conn->prepare("SELECT id_admin,username,password FROM admin WHERE username=? LIMIT 1");
    $stmt->bind_param("s",$username); $stmt->execute(); $admin=$stmt->get_result()->fetch_assoc();
    if($admin && password_verify($password,$admin['password'])){
        session_regenerate_id(true); $_SESSION['admin_id']=$admin['id_admin']; $_SESSION['admin_username']=$admin['username']; redirect('dashboard.php');
    } else $error='Username atau password salah.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login Admin | SUMMITRA</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-body"><div class="login-card"><a href="../index.php"><img class="login-logo" src="../assets/images/logo-summitra.jpg" alt="SUMMITRA"></a><h1>Login Admin</h1><p>Masuk untuk mengelola toko SUMMITRA.</p><?php if($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><form method="post"><label>Username<input name="username" required autofocus></label><label>Password<input type="password" name="password" required></label><button class="btn btn-wide">Masuk Dashboard</button></form><a class="text-link" href="../index.php">← Kembali ke website</a></div></body></html>
