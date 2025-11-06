<?php
require_once 'config/database.php';

// Ambil pengaturan koperasi
$query_setting = "SELECT * FROM pengaturan LIMIT 1";
$result_setting = mysqli_query($conn, $query_setting);
$setting = mysqli_fetch_assoc($result_setting);

// Ambil pengumuman aktif
$query_pengumuman = "SELECT * FROM pengumuman WHERE status = 'aktif' ORDER BY tanggal_posting DESC LIMIT 3";
$result_pengumuman = mysqli_query($conn, $query_pengumuman);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $setting['nama_koperasi']; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #4D58DB 0%, #C4A3C6 100%);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        
        .hero-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .hero-description {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .feature-card {
            text-align: center;
            padding: 2rem;
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .announcement-card {
            background: white;
            padding: 1.5rem;
            border-left: 4px solid #4D58DB;
            margin-bottom: 1rem;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .announcement-title {
            font-size: 1.2rem;
            color: #4D58DB;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .announcement-date {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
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

    <!-- Hero Section -->
    <div class="container">
        <div class="hero-section">
            <h1 class="hero-title">Selamat Datang di <?php echo $setting['nama_koperasi']; ?></h1>
            <p class="hero-description">
                <?php echo $setting['deskripsi']; ?>
            </p>
            <div style="margin-top: 2rem;">
                <a href="katalog.php" class="btn btn-warning" style="font-size: 1.2rem; padding: 1rem 2rem;">
                    🛍️ Belanja Sekarang
                </a>
            </div>
        </div>

        <!-- Features -->
        <div class="features-grid">
            <div class="feature-card card">
                <div class="feature-icon">📦</div>
                <h3>Produk Lengkap</h3>
                <p>Menyediakan berbagai kebutuhan sembako, alat tulis, pakaian, dan elektronik</p>
            </div>
            <div class="feature-card card">
                <div class="feature-icon">💰</div>
                <h3>Harga Terjangkau</h3>
                <p>Harga khusus untuk anggota koperasi dengan sistem pembayaran yang fleksibel</p>
            </div>
            <div class="feature-card card">
                <div class="feature-icon">🚀</div>
                <h3>Proses Cepat</h3>
                <p>Sistem pemesanan mudah dan proses pengambilan barang yang cepat</p>
            </div>
            <div class="feature-card card">
                <div class="feature-icon">🤝</div>
                <h3>Terpercaya</h3>
                <p>Dikelola oleh pegawai BPS untuk melayani kebutuhan anggota koperasi</p>
            </div>
        </div>

        <!-- Pengumuman -->
        <?php if (mysqli_num_rows($result_pengumuman) > 0): ?>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">📢 Pengumuman Terbaru</h2>
            </div>
            <?php while ($pengumuman = mysqli_fetch_assoc($result_pengumuman)): ?>
            <div class="announcement-card">
                <div class="announcement-title"><?php echo $pengumuman['judul']; ?></div>
                <div class="announcement-date">
                    📅 <?php echo format_tanggal($pengumuman['tanggal_posting']); ?>
                </div>
                <p><?php echo nl2br($pengumuman['isi']); ?></p>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>

        <!-- Info Koperasi -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">ℹ️ Informasi Koperasi</h2>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div>
                    <h3 style="color: #4D58DB; margin-bottom: 0.5rem;">📍 Alamat</h3>
                    <p><?php echo $setting['alamat']; ?></p>
                </div>
                <div>
                    <h3 style="color: #4D58DB; margin-bottom: 0.5rem;">📞 Kontak</h3>
                    <p>Telepon: <?php echo $setting['no_telp']; ?></p>
                    <p>Email: <?php echo $setting['email']; ?></p>
                </div>
                <div>
                    <h3 style="color: #4D58DB; margin-bottom: 0.5rem;">🕒 Jam Operasional</h3>
                    <p><?php echo $setting['jam_buka']; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; 2025 <?php echo $setting['nama_koperasi']; ?>. All rights reserved.</p>
            <p>Melayani dengan sepenuh hati untuk kesejahteraan anggota</p>
        </div>
    </footer>

    <script>
        // Update cart count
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
