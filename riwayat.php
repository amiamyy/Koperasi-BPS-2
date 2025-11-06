<?php
require_once 'config/database.php';

// Ambil pengaturan koperasi
$query_setting = "SELECT * FROM pengaturan LIMIT 1";
$result_setting = mysqli_query($conn, $query_setting);
$setting = mysqli_fetch_assoc($result_setting);

// Cari transaksi berdasarkan nama
$transaksi = null;
$details = null;

if (isset($_POST['cari_transaksi'])) {
    $nama = clean_input($_POST['nama']);
    
    // Query transaksi
    $query_transaksi = "SELECT * FROM transaksi 
                        WHERE nama_pembeli LIKE '%$nama%' 
                        ORDER BY tanggal_transaksi DESC";
    $result_transaksi = mysqli_query($conn, $query_transaksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - <?php echo $setting['nama_koperasi']; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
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
        <h1 style="color: #4D58DB; margin-bottom: 1rem;">📜 Riwayat Transaksi</h1>
        
        <!-- Search Form -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Cari Transaksi Anda</h2>
            </div>
            <form method="POST">
                <div style="display: grid; grid-template-columns: 1fr auto; gap: 1rem;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Masukkan Nama Anda</label>
                        <input type="text" name="nama" class="form-control" 
                               placeholder="Nama lengkap atau sebagian nama" required
                               value="<?php echo isset($_POST['nama']) ? $_POST['nama'] : ''; ?>">
                    </div>
                    <div style="display: flex; align-items: end;">
                        <button type="submit" name="cari_transaksi" class="btn btn-primary">
                            🔍 Cari Transaksi
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Results -->
        <?php if (isset($result_transaksi)): ?>
            <?php if (mysqli_num_rows($result_transaksi) > 0): ?>
                <?php while ($transaksi = mysqli_fetch_assoc($result_transaksi)): ?>
                    <?php
                    // Get transaction details
                    $id_trans = $transaksi['id_transaksi'];
                    $query_detail = "SELECT * FROM detail_transaksi WHERE id_transaksi = $id_trans";
                    $result_detail = mysqli_query($conn, $query_detail);
                    ?>
                    
                    <div class="card">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                            <div>
                                <h3 style="color: #4D58DB; margin-bottom: 0.5rem;">
                                    Transaksi #<?php echo $transaksi['id_transaksi']; ?>
                                </h3>
                                <p><strong>Nama:</strong> <?php echo $transaksi['nama_pembeli']; ?></p>
                                <p><strong>Tanggal:</strong> <?php echo format_tanggal($transaksi['tanggal_transaksi']); ?></p>
                                <p><strong>Pembayaran:</strong> 
                                    <?php 
                                    $metode = [
                                        'tunai' => '💵 Tunai',
                                        'scan_barcode' => '📱 Scan Barcode',
                                        'potong_gaji' => '💳 Potong Gaji'
                                    ];
                                    echo $metode[$transaksi['metode_pembayaran']];
                                    ?>
                                </p>
                            </div>
                            <div style="text-align: right;">
                                <span class="badge badge-<?php echo $transaksi['status']; ?>">
                                    <?php echo strtoupper($transaksi['status']); ?>
                                </span>
                                <div style="font-size: 1.5rem; font-weight: bold; color: #4D58DB; margin-top: 0.5rem;">
                                    <?php echo format_rupiah($transaksi['total_harga']); ?>
                                </div>
                            </div>
                        </div>
                        
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($detail = mysqli_fetch_assoc($result_detail)): ?>
                                <tr>
                                    <td><?php echo $detail['nama_barang']; ?></td>
                                    <td><?php echo format_rupiah($detail['harga']); ?></td>
                                    <td><?php echo $detail['jumlah']; ?></td>
                                    <td><?php echo format_rupiah($detail['subtotal']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        
                        <?php if ($transaksi['keterangan']): ?>
                        <div style="margin-top: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 5px;">
                            <strong>Keterangan:</strong> <?php echo $transaksi['keterangan']; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="card" style="text-align: center; padding: 3rem;">
                    <p style="font-size: 3rem;">📭</p>
                    <h3>Tidak ada transaksi ditemukan</h3>
                    <p>Coba periksa kembali nama yang Anda masukkan</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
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
