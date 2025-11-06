-- Database Koperasi BPS Bangkalan
-- Tanggal: 6 November 2025

CREATE DATABASE IF NOT EXISTS koperasi_bps;
USE koperasi_bps;

-- Tabel Kategori Barang
CREATE TABLE kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Barang
CREATE TABLE barang (
    id_barang INT PRIMARY KEY AUTO_INCREMENT,
    id_kategori INT,
    nama_barang VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL
);

-- Tabel Anggota
CREATE TABLE anggota (
    id_anggota INT PRIMARY KEY AUTO_INCREMENT,
    nama_lengkap VARCHAR(200) NOT NULL,
    nip VARCHAR(50) UNIQUE,
    unit_kerja VARCHAR(200),
    no_telp VARCHAR(20),
    email VARCHAR(100),
    alamat TEXT,
    saldo_simpanan DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Transaksi
CREATE TABLE transaksi (
    id_transaksi INT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT,
    nama_pembeli VARCHAR(200) NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    metode_pembayaran ENUM('tunai', 'scan_barcode', 'potong_gaji') NOT NULL,
    status ENUM('pending', 'proses', 'selesai', 'dibatalkan') DEFAULT 'pending',
    tanggal_transaksi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    keterangan TEXT,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE SET NULL
);

-- Tabel Detail Transaksi
CREATE TABLE detail_transaksi (
    id_detail INT PRIMARY KEY AUTO_INCREMENT,
    id_transaksi INT,
    id_barang INT,
    nama_barang VARCHAR(200),
    harga DECIMAL(10,2),
    jumlah INT NOT NULL,
    subtotal DECIMAL(10,2),
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE SET NULL
);

-- Tabel Admin
CREATE TABLE admin (
    id_admin INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(200),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pengumuman
CREATE TABLE pengumuman (
    id_pengumuman INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    tanggal_posting TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
);

-- Tabel Pengaturan Website
CREATE TABLE pengaturan (
    id_setting INT PRIMARY KEY AUTO_INCREMENT,
    nama_koperasi VARCHAR(200) DEFAULT 'Koperasi BPS Bangkalan',
    alamat TEXT,
    no_telp VARCHAR(20),
    email VARCHAR(100),
    jam_buka VARCHAR(100),
    deskripsi TEXT,
    logo VARCHAR(255)
);

-- Insert Data Default
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Sembako', 'Kebutuhan bahan makanan pokok'),
('Alat Tulis', 'Peralatan tulis kantor dan sekolah'),
('Pakaian', 'Pakaian dan aksesoris'),
('Elektronik', 'Peralatan elektronik'),
('Lainnya', 'Kategori lainnya');

INSERT INTO admin (username, password, nama_lengkap, email) VALUES
('admin', MD5('admin123'), 'Administrator', 'admin@koperasibps.com');

INSERT INTO pengaturan (nama_koperasi, alamat, no_telp, email, jam_buka, deskripsi) VALUES
('Koperasi BPS Bangkalan', 
'Kantor BPS Kabupaten Bangkalan, Jl. Soekarno Hatta, Bangkalan', 
'(031) 3095426', 
'koperasi@bps-bangkalan.go.id', 
'Senin - Jumat: 08.00 - 16.00 WIB',
'Koperasi pegawai BPS Bangkalan yang melayani kebutuhan sembako, alat tulis, dan berbagai kebutuhan anggota dengan sistem yang mudah dan terpercaya.');

-- Insert Sample Data Barang
INSERT INTO barang (id_kategori, nama_barang, deskripsi, harga, stok, gambar) VALUES
(1, 'Beras Premium 5kg', 'Beras kualitas premium', 75000, 50, 'beras.jpg'),
(1, 'Minyak Goreng 2L', 'Minyak goreng kemasan 2 liter', 32000, 100, 'minyak.jpg'),
(1, 'Gula Pasir 1kg', 'Gula pasir putih', 15000, 80, 'gula.jpg'),
(2, 'Pulpen Hitam', 'Pulpen tinta hitam', 3000, 200, 'pulpen.jpg'),
(2, 'Buku Tulis 100 lembar', 'Buku tulis bergaris', 8000, 150, 'buku.jpg'),
(3, 'Kemeja Putih', 'Kemeja putih lengan panjang', 125000, 30, 'kemeja.jpg');

-- Insert Sample Data Anggota
INSERT INTO anggota (nama_lengkap, nip, unit_kerja, no_telp, email) VALUES
('Budi Santoso', '198501012010011001', 'Subbag Tata Usaha', '081234567890', 'budi@bps.go.id'),
('Siti Aminah', '199002022015022001', 'Seksi Statistik Sosial', '081234567891', 'siti@bps.go.id'),
('Ahmad Ridwan', '198803032012011002', 'Seksi Statistik Produksi', '081234567892', 'ahmad@bps.go.id');
