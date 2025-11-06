# 🏪 Website Koperasi BPS Bangkalan

Website sistem koperasi lengkap untuk BPS Bangkalan dengan fitur manajemen barang, transaksi, anggota, dan laporan.

## 🎨 Color Palette
- Primary Yellow: `#F4F754`
- Secondary Tan: `#C9B582`
- Accent Lavender: `#C4A3C6`
- Primary Blue: `#4D58DB`

## ✨ Fitur Utama

### 👨‍💼 Admin (Petugas Koperasi)

#### 📊 Dashboard Admin
- Ringkasan penjualan, stok, dan transaksi anggota
- Notifikasi permintaan pembelian/peminjaman barang
- Grafik statistik penjualan

#### 📦 Manajemen Barang
- Tambah, ubah, hapus data barang
- Atur kategori (sembako, alat tulis, pakaian, dll)
- Pantau stok dan harga
- Alert untuk stok rendah

#### 💳 Manajemen Transaksi
- Verifikasi pesanan anggota
- Cetak nota transaksi
- Download laporan Excel
- Kelola status pembayaran (tunai / scan barcode / potong gaji)

#### 👥 Manajemen Anggota
- Tambah & kelola data user
- Lihat riwayat pembelian anggota
- Data lengkap anggota (NIP, unit kerja, kontak)

#### 📈 Laporan
- Laporan keuangan bulanan
- Laporan stok barang
- Laporan transaksi
- Export ke Excel
- Statistik penjualan per produk

#### ⚙️ Pengaturan Website
- Kelola profil koperasi
- Atur jam buka dan kontak
- Upload pengumuman atau berita koperasi

### 👤 User (Anggota Koperasi / Pegawai BPS)

#### 🏠 Beranda
- Info terbaru tentang koperasi
- Pengumuman dan promo
- Informasi kontak koperasi

#### 🛍️ Katalog Barang
- Daftar produk dengan gambar, harga, dan stok
- Filter berdasarkan kategori
- Pencarian produk

#### 🛒 Keranjang Belanja
- Tambah barang ke keranjang
- Checkout dengan memasukkan nama
- Pilih metode pembayaran (tunai / scan barcode / potong gaji)
- Lihat status pesanan

#### 📜 Riwayat Transaksi
- Lihat daftar pembelian yang sudah dilakukan
- Status pesanan (pending, proses, selesai, dibatalkan)
- Detail transaksi

#### 📞 Kontak & Bantuan
- Formulir kontak
- FAQ (Pertanyaan Umum)
- Info kontak pengurus koperasi

## 🚀 Cara Instalasi

### Requirement
- XAMPP (Apache + MySQL + PHP)
- Browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi

1. **Copy folder ke XAMPP**
   ```
   Copy folder 'koperasi' ke: C:\xampp\htdocs\
   ```

2. **Buat Database**
   - Buka phpMyAdmin: `http://localhost/phpmyadmin`
   - Import file `database.sql` untuk membuat database dan tabel

3. **Konfigurasi Database**
   - Buka file `config/database.php`
   - Sesuaikan pengaturan database jika perlu:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'koperasi_bps');
     ```

4. **Akses Website**
   - User: `http://localhost/koperasi/`
   - Admin: `http://localhost/koperasi/admin/login.php`

## 🔐 Login Admin Default

```
Username: admin
Password: admin123
```

**⚠️ PENTING: Ubah password default setelah login pertama kali!**

## 📁 Struktur Folder

```
koperasi/
├── admin/                    # Panel admin
│   ├── login.php            # Halaman login admin
│   ├── dashboard.php        # Dashboard admin
│   ├── barang.php           # Manajemen barang
│   ├── kategori.php         # Manajemen kategori
│   ├── transaksi.php        # Manajemen transaksi
│   ├── anggota.php          # Manajemen anggota
│   ├── laporan.php          # Laporan & statistik
│   ├── pengumuman.php       # Manajemen pengumuman
│   ├── pengaturan.php       # Pengaturan website
│   ├── cetak_nota.php       # Cetak nota transaksi
│   └── export_excel.php     # Export laporan Excel
├── assets/
│   └── css/
│       └── style.css        # Stylesheet utama
├── config/
│   └── database.php         # Konfigurasi database
├── index.php                # Halaman beranda
├── katalog.php              # Halaman katalog barang
├── keranjang.php            # Halaman keranjang belanja
├── riwayat.php              # Halaman riwayat transaksi
├── kontak.php               # Halaman kontak
├── database.sql             # File SQL database
└── README.md                # Dokumentasi
```

## 💾 Database Tables

- `admin` - Data admin/petugas koperasi
- `anggota` - Data anggota koperasi
- `kategori` - Kategori produk
- `barang` - Data produk/barang
- `transaksi` - Data transaksi
- `detail_transaksi` - Detail item transaksi
- `pengumuman` - Pengumuman koperasi
- `pengaturan` - Pengaturan website

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP (Native)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Design**: Custom CSS dengan color palette khusus
- **Storage**: LocalStorage untuk keranjang belanja

## 📋 Fitur Unggulan

✅ **Tanpa Login untuk User** - Cukup masukkan nama saat checkout
✅ **Responsive Design** - Dapat diakses dari desktop dan mobile
✅ **Real-time Cart** - Keranjang belanja tersimpan di browser
✅ **Print Nota** - Cetak nota transaksi langsung
✅ **Export Excel** - Download laporan dalam format Excel
✅ **Multi Payment** - Tunai, Scan Barcode, Potong Gaji
✅ **Stock Management** - Pantau stok real-time
✅ **Transaction History** - Riwayat pembelian lengkap
✅ **Alert System** - Notifikasi stok rendah dan transaksi pending

## 🎯 Cara Penggunaan

### Untuk User/Anggota:

1. Buka website `http://localhost/koperasi/`
2. Klik menu **Katalog Barang**
3. Pilih barang yang ingin dibeli
4. Klik **Tambah ke Keranjang**
5. Buka **Keranjang** untuk checkout
6. Masukkan nama Anda dan pilih metode pembayaran
7. Klik **Proses Checkout**
8. Catat nomor transaksi Anda
9. Tunjukkan nomor transaksi ke petugas untuk pengambilan barang

### Untuk Admin:

1. Login ke `http://localhost/koperasi/admin/`
2. Gunakan menu sidebar untuk mengakses fitur:
   - **Dashboard**: Lihat ringkasan dan statistik
   - **Manajemen Barang**: Tambah/edit/hapus produk
   - **Transaksi**: Verifikasi dan kelola pesanan
   - **Anggota**: Kelola data anggota
   - **Laporan**: Lihat dan download laporan
   - **Pengumuman**: Posting pengumuman
   - **Pengaturan**: Ubah info koperasi

## 📊 Laporan yang Tersedia

- Laporan Transaksi Harian
- Laporan Pendapatan Bulanan
- Laporan Barang Terlaris
- Laporan Stok Barang
- Laporan Metode Pembayaran
- Export semua laporan ke Excel

## 🔧 Kustomisasi

### Mengubah Warna
Edit file `assets/css/style.css` pada bagian `:root`:
```css
:root {
    --primary-yellow: #F4F754;
    --secondary-tan: #C9B582;
    --accent-lavender: #C4A3C6;
    --primary-blue: #4D58DB;
}
```

### Menambah Kategori
Login sebagai admin → Menu Kategori → Tambah Kategori

### Menambah Admin Baru
Jalankan query SQL di phpMyAdmin:
```sql
INSERT INTO admin (username, password, nama_lengkap, email) 
VALUES ('username_baru', MD5('password_baru'), 'Nama Lengkap', 'email@example.com');
```

## ⚠️ Troubleshooting

### Database tidak terkoneksi
- Pastikan XAMPP Apache dan MySQL sudah running
- Cek konfigurasi di `config/database.php`
- Pastikan database `koperasi_bps` sudah dibuat

### Error saat upload/import database
- Buka phpMyAdmin
- Pilih database `koperasi_bps`
- Klik tab Import
- Pilih file `database.sql`
- Klik Go

### Keranjang tidak menyimpan
- Pastikan browser mendukung LocalStorage
- Clear cache browser
- Coba browser lain

## 📞 Support

Jika ada pertanyaan atau issue, silakan hubungi developer sistem atau tim IT BPS Bangkalan.

## 📝 Catatan

- Website ini dibuat khusus untuk Koperasi BPS Bangkalan
- Pastikan backup database secara berkala
- Ubah password admin default untuk keamanan
- Update stok barang secara berkala
- Monitor transaksi pending secara rutin

## 📜 License

Copyright © 2025 Koperasi BPS Bangkalan. All rights reserved.

---

**Dikembangkan dengan ❤️ untuk Koperasi BPS Bangkalan**
