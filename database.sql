CREATE DATABASE IF NOT EXISTS summitra_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE summitra_db;

CREATE TABLE IF NOT EXISTS admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT NOT NULL,
  nama_produk VARCHAR(120) NOT NULL,
  deskripsi TEXT NOT NULL,
  harga_sewa INT NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  gambar VARCHAR(255) NOT NULL,
  CONSTRAINT fk_produk_kategori FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  no_whatsapp VARCHAR(20) NOT NULL,
  email VARCHAR(100) NULL,
  alamat TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS penyewaan (
  id_penyewaan INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan INT NOT NULL,
  tanggal_sewa DATE NOT NULL,
  tanggal_kembali DATE NOT NULL,
  total_harga INT NOT NULL,
  status ENUM('Menunggu Konfirmasi','Dikonfirmasi','Sedang Disewa','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu Konfirmasi',
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sewa_pelanggan FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_penyewaan (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_penyewaan INT NOT NULL,
  id_produk INT NOT NULL,
  jumlah INT NOT NULL,
  subtotal INT NOT NULL,
  CONSTRAINT fk_detail_sewa FOREIGN KEY (id_penyewaan) REFERENCES penyewaan(id_penyewaan)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detail_produk FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT IGNORE INTO kategori(nama_kategori) VALUES
('Tas Carrier'),('Tenda'),('Sleeping Bag'),('Sepatu Gunung'),
('Kompor Portable'),('Matras'),('Headlamp'),('Trekking Pole');

INSERT INTO produk(id_kategori,nama_produk,deskripsi,harga_sewa,stok,gambar)
SELECT id_kategori,'Carrier Eiger 45L','Tas carrier 45 liter untuk perjalanan pendakian singkat. Memiliki kompartemen luas dan tali penyangga.',35000,5,'https://images.unsplash.com/photo-1551632811-561732d1e306?w=900'
FROM kategori WHERE nama_kategori='Tas Carrier'
AND NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Carrier Eiger 45L');
INSERT INTO produk(id_kategori,nama_produk,deskripsi,harga_sewa,stok,gambar)
SELECT id_kategori,'Tenda Dome 2 Person','Tenda dome untuk dua orang, cocok untuk kegiatan camping dan pendakian.',45000,4,'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=900'
FROM kategori WHERE nama_kategori='Tenda'
AND NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Tenda Dome 2 Person');
INSERT INTO produk(id_kategori,nama_produk,deskripsi,harga_sewa,stok,gambar)
SELECT id_kategori,'Sleeping Bag Polar','Kantong tidur hangat untuk membantu menjaga kenyamanan saat beristirahat di alam terbuka.',18000,8,'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=900'
FROM kategori WHERE nama_kategori='Sleeping Bag'
AND NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Sleeping Bag Polar');
INSERT INTO produk(id_kategori,nama_produk,deskripsi,harga_sewa,stok,gambar)
SELECT id_kategori,'Sepatu Hiking','Sepatu hiking dengan sol berpola untuk membantu cengkeraman di jalur pendakian.',30000,6,'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=900'
FROM kategori WHERE nama_kategori='Sepatu Gunung'
AND NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Sepatu Hiking');
INSERT INTO produk(id_kategori,nama_produk,deskripsi,harga_sewa,stok,gambar)
SELECT id_kategori,'Kompor Portable','Kompor ringkas untuk memasak selama camping. Mudah dibawa di dalam tas.',15000,7,'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=900'
FROM kategori WHERE nama_kategori='Kompor Portable'
AND NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Kompor Portable');
INSERT INTO produk(id_kategori,nama_produk,deskripsi,harga_sewa,stok,gambar)
SELECT id_kategori,'Matras Camping','Matras alas tidur ringan untuk membantu mengurangi kontak langsung dengan permukaan tanah.',10000,10,'https://images.unsplash.com/photo-1504851149312-7a075b496cc7?w=900'
FROM kategori WHERE nama_kategori='Matras'
AND NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Matras Camping');
INSERT INTO produk(id_kategori,nama_produk,deskripsi,harga_sewa,stok,gambar)
SELECT id_kategori,'Headlamp LED','Lampu kepala LED untuk membantu penerangan saat aktivitas malam hari.',12000,9,'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=900'
FROM kategori WHERE nama_kategori='Headlamp'
AND NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Headlamp LED');
INSERT INTO produk(id_kategori,nama_produk,deskripsi,harga_sewa,stok,gambar)
SELECT id_kategori,'Trekking Pole Adjustable','Tongkat trekking yang dapat disesuaikan untuk membantu menjaga keseimbangan saat berjalan.',16000,8,'https://images.unsplash.com/photo-1551632811-561732d1e306?w=900'
FROM kategori WHERE nama_kategori='Trekking Pole'
AND NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk='Trekking Pole Adjustable');
