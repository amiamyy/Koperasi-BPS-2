<?php
require_once 'config/database.php';

// Ambil pengaturan koperasi
$query_setting = "SELECT * FROM pengaturan LIMIT 1";
$result_setting = mysqli_query($conn, $query_setting);
$setting = mysqli_fetch_assoc($result_setting);

// Proses form kontak
if (isset($_POST['submit_kontak'])) {
    $nama = clean_input($_POST['nama']);
    $email = clean_input($_POST['email']);
    $pesan = clean_input($_POST['pesan']);
    
    // Simpan ke database atau kirim email (untuk contoh, kita tampilkan success message)
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak & Bantuan - <?php echo $setting['nama_koperasi']; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .contact-card {
            text-align: center;
            padding: 2rem;
        }
        
        .contact-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .map-container {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #C9B582 0%, #C4A3C6 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <a href="index.php" class="logo">
                <span>🏪</span> <?php echo $setting['nama_koperasi']; ?>
            </a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="katalog.php">Katalog Barang</a></li>
                    <li><a href="keranjang.php">🛒 Keranjang <span id="cart-count"></span></a></li>
                    <li><a href="riwayat.php">Riwayat</a></li>
                    <li><a href="kontak.php">Kontak</a></li>
                    <li><a href="admin/login.php" style="background: #F4F754; color: #2c3e50; border-radius: 5px;">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <h1 style="color: #4D58DB; margin-bottom: 1rem;">📞 Kontak & Bantuan</h1>
        
        <?php if (isset($success)): ?>
        <div class="alert alert-success">
            ✅ Pesan Anda berhasil dikirim! Kami akan segera merespons.
        </div>
        <?php endif; ?>
        
        <!-- Contact Info Cards -->
        <div class="contact-grid">
            <div class="contact-card card">
                <div class="contact-icon">📍</div>
                <h3 style="color: #4D58DB; margin-bottom: 1rem;">Alamat</h3>
                <p><?php echo $setting['alamat']; ?></p>
            </div>
            
            <div class="contact-card card">
                <div class="contact-icon">📞</div>
                <h3 style="color: #4D58DB; margin-bottom: 1rem;">Telepon</h3>
                <p><?php echo $setting['no_telp']; ?></p>
            </div>
            
            <div class="contact-card card">
                <div class="contact-icon">📧</div>
                <h3 style="color: #4D58DB; margin-bottom: 1rem;">Email</h3>
                <p><?php echo $setting['email']; ?></p>
            </div>
            
            <div class="contact-card card">
                <div class="contact-icon">🕒</div>
                <h3 style="color: #4D58DB; margin-bottom: 1rem;">Jam Operasional</h3>
                <p><?php echo $setting['jam_buka']; ?></p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Contact Form -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">📝 Kirim Pesan</h2>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="nama" class="form-control" 
                               placeholder="Masukkan nama Anda" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" 
                               placeholder="email@example.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Pesan / Pertanyaan *</label>
                        <textarea name="pesan" class="form-control" rows="6" 
                                  placeholder="Tuliskan pesan atau pertanyaan Anda..." required></textarea>
                    </div>
                    
                    <button type="submit" name="submit_kontak" class="btn btn-primary" style="width: 100%;">
                        📤 Kirim Pesan
                    </button>
                </form>
            </div>
            
            <!-- FAQ -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">❓ FAQ (Pertanyaan Umum)</h2>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <h4 style="color: #4D58DB; margin-bottom: 0.5rem;">Bagaimana cara berbelanja?</h4>
                    <p>Anda cukup masuk ke halaman Katalog Barang, pilih barang yang ingin dibeli, 
                    tambahkan ke keranjang, lalu lakukan checkout dengan memasukkan nama Anda.</p>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <h4 style="color: #4D58DB; margin-bottom: 0.5rem;">Metode pembayaran apa saja yang tersedia?</h4>
                    <p>Kami menerima pembayaran tunai, scan barcode, dan potong gaji untuk anggota koperasi.</p>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <h4 style="color: #4D58DB; margin-bottom: 0.5rem;">Bagaimana cara mengambil barang?</h4>
                    <p>Setelah checkout berhasil, Anda akan mendapat nomor transaksi. 
                    Tunjukkan nomor transaksi ke petugas koperasi untuk pengambilan barang.</p>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <h4 style="color: #4D58DB; margin-bottom: 0.5rem;">Apakah bisa membatalkan pesanan?</h4>
                    <p>Pembatalan pesanan dapat dilakukan dengan menghubungi petugas koperasi 
                    sebelum barang diambil.</p>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <h4 style="color: #4D58DB; margin-bottom: 0.5rem;">Bagaimana cara melihat riwayat transaksi?</h4>
                    <p>Masuk ke halaman Riwayat Transaksi dan masukkan nama Anda untuk melihat 
                    semua transaksi yang pernah dilakukan.</p>
                </div>
            </div>
        </div>
        
        <!-- Map Placeholder -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">🗺️ Lokasi Kami</h2>
            </div>
            <div class="map-container">
                📍 Peta Lokasi
            </div>
            <p style="margin-top: 1rem; text-align: center; color: #666;">
                Kantor BPS Kabupaten Bangkalan, Jl. Soekarno Hatta, Bangkalan
            </p>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; 2025 <?php echo $setting['nama_koperasi']; ?>. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            const cartCountElement = document.getElementById('cart-count');
            if (count > 0) {
                cartCountElement.textContent = `(${count})`;
                cartCountElement.style.color = '#F4F754';
                cartCountElement.style.fontWeight = 'bold';
            } else {
                cartCountElement.textContent = '';
            }
        }
        
        updateCartCount();
    </script>
</body>
</html>
