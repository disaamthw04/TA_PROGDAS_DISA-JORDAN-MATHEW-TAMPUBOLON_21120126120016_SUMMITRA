<?php
require_once 'config/koneksi.php';
$page_title='Kontak | SUMMITRA'; $pesan='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nama=trim($_POST['nama']??''); $email=trim($_POST['email']??''); $isi=trim($_POST['pesan']??'');
    if($nama!=='' && filter_var($email,FILTER_VALIDATE_EMAIL) && $isi!==''){
        // Form sederhana: arahkan pelanggan ke WhatsApp agar pesan dapat ditindaklanjuti.
        $wa='6281234567890'; $text=urlencode("Halo SUMMITRA, saya $nama ($email).\n$isi");
        redirect("https://wa.me/$wa?text=$text");
    } else $pesan='Mohon isi nama, email yang valid, dan pesan.';
}
require 'includes/header.php';
?>
<section class="page-banner"><div class="container"><span class="eyebrow">KAMI SIAP MEMBANTU</span><h1>Hubungi SUMMITRA</h1><p>Ada pertanyaan tentang perlengkapan atau penyewaan? Hubungi kami.</p></div></section>
<section class="section container contact-layout"><div class="contact-info"><h2>Kontak Kami</h2><div class="contact-item"><strong>WhatsApp</strong><p>08xx-xxxx-xxxx (ganti dengan nomor bisnis)</p></div><div class="contact-item"><strong>Email</strong><p>halo@summitra.id</p></div><div class="contact-item"><strong>Alamat usaha</strong><p>Tambahkan alamat lengkap usaha SUMMITRA.</p></div><div class="contact-item"><strong>Instagram</strong><p>@summitra.outdoor</p></div></div>
<form class="contact-form" method="post"><h2>Kirim Pesan</h2><?php if($pesan): ?><div class="notice error"><?= e($pesan) ?></div><?php endif; ?><label>Nama<input name="nama" required></label><label>Email<input type="email" name="email" required></label><label>Pesan<textarea name="pesan" rows="5" required></textarea></label><button class="btn" type="submit">Kirim melalui WhatsApp</button><small class="muted">Ganti nomor WhatsApp pada file kontak.php sebelum website dipublikasikan.</small></form></section>
<?php require 'includes/footer.php'; ?>
