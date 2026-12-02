SUMMITRA – SEWA ALAT OUTDOOR
================================

TEKNOLOGI
- PHP Native (disarankan PHP 8.x)
- MySQL / MariaDB
- HTML, CSS, JavaScript sederhana
- XAMPP dan phpMyAdmin

CARA INSTALASI
1. Ekstrak folder "summitra" ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, pilih file database.sql dari folder project, lalu klik Import.
   File SQL akan membuat database summitra_db, tabel, kategori, dan contoh produk.
5. Pastikan konfigurasi di config/koneksi.php sesuai XAMPP:
   host localhost, user root, password kosong, database summitra_db.
6. Buka http://localhost/summitra/
7. Buat akun admin pertama melalui:
   http://localhost/summitra/admin/buat-admin.php
   Username minimal 4 karakter, password minimal 8 karakter.
8. Setelah akun admin berhasil dibuat, HAPUS file admin/buat-admin.php.
9. Login melalui http://localhost/summitra/admin/login.php

AKUN ADMIN
Akun admin dibuat sendiri saat pertama kali instalasi. Password disimpan menggunakan password_hash()
dan diverifikasi menggunakan password_verify(). Tidak ada password default yang ditanam di source code.

PENGATURAN YANG WAJIB DISESUAIKAN
- Ganti nomor WhatsApp contoh di kontak.php dengan nomor bisnis SUMMITRA.
- Ganti email, alamat, dan Instagram pada includes/footer.php serta kontak.php.
- Foto produk contoh menggunakan URL gambar Unsplash. Koneksi internet diperlukan untuk memuat foto.
  Admin dapat mengganti URL gambar atau mengunggah JPG/JPEG/PNG/WEBP maksimal 2 MB. File yang diunggah disimpan di assets/images/produk/.
- Logo asli yang dilampirkan digunakan apa adanya di assets/images/logo-summitra.jpg.

CATATAN FITUR
- Penyewaan satu produk per transaksi pada versi sederhana ini.
- Durasi dihitung dari tanggal mulai sampai tanggal kembali; tanggal kembali tidak dihitung sebagai hari sewa.
  Contoh 1 Juni sampai 3 Juni = 2 hari.
- Total = harga sewa per hari x jumlah hari x jumlah barang.
- Stok dicek ketika pesanan dikirim, tetapi tidak otomatis dikurangi/direservasi.
  Admin perlu mengelola stok dan ketersediaan untuk menghindari pemesanan bertumpuk.
- Form kontak mengarahkan pesan ke WhatsApp; ubah nomor tujuan pada kontak.php.
- Sebelum dipakai secara publik, tambahkan HTTPS, proteksi CSRF, pembatasan percobaan login,
  validasi ketersediaan tanggal, serta kebijakan pencadangan database.

STRUKTUR UTAMA
summitra/
|-- admin/
|   |-- index.php
|   |-- login.php
|   |-- buat-admin.php
|   |-- dashboard.php
|   |-- produk.php
|   |-- form_produk.php
|   |-- tambah_produk.php
|   |-- edit_produk.php
|   |-- pesanan.php
|   `-- logout.php
|-- assets/
|   |-- css/style.css
|   |-- js/script.js
|   `-- images/
       |-- logo-summitra.jpg
       `-- produk/ (foto produk yang diunggah admin)
|-- config/koneksi.php
|-- includes/header.php
|-- includes/footer.php
|-- index.php
|-- katalog.php
|-- detail.php
|-- proses-sewa.php
|-- cara-sewa.php
|-- tentang.php
|-- kontak.php
|-- database.sql
`-- README.txt

PENYIMPANAN FOTO PRODUK
- Foto yang diunggah dari halaman admin akan masuk ke assets/images/produk/.
- Folder dibuat otomatis saat upload pertama kali jika belum tersedia.
- Saat mengedit produk, gambar lama tetap digunakan jika tidak memilih file baru.
- Jangan menghapus foto yang masih digunakan oleh data produk.

CATATAN KODE
- File PHP ditulis dengan indentasi dan pemisahan baris agar mudah dipelajari.
- Fungsi upload_gambar_produk() berada di config/koneksi.php dan digunakan oleh tambah_produk.php serta edit_produk.php.
