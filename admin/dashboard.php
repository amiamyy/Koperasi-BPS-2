<?php
require_once '../config/database.php';
require_once 'check_admin.php';

// Ambil statistik
$query_total_barang = "SELECT COUNT(*) as total FROM barang";
$total_barang = mysqli_fetch_assoc(mysqli_query($conn, $query_total_barang))['total'];

$query_total_anggota = "SELECT COUNT(*) as total FROM anggota";
$total_anggota = mysqli_fetch_assoc(mysqli_query($conn, $query_total_anggota))['total'];

$query_transaksi_hari_ini = "SELECT COUNT(*) as total FROM transaksi WHERE DATE(tanggal_transaksi) = CURDATE()";
$transaksi_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, $query_transaksi_hari_ini))['total'];

$query_pendapatan_hari_ini = "SELECT SUM(total_harga) as total FROM transaksi 
                               WHERE DATE(tanggal_transaksi) = CURDATE() AND status != 'dibatalkan'";
$pendapatan_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, $query_pendapatan_hari_ini))['total'] ?? 0;

$query_pending = "SELECT COUNT(*) as total FROM transaksi WHERE status = 'pending'";
$transaksi_pending = mysqli_fetch_assoc(mysqli_query($conn, $query_pending))['total'];

$query_stok_rendah = "SELECT COUNT(*) as total FROM barang WHERE stok < 10";
$stok_rendah = mysqli_fetch_assoc(mysqli_query($conn, $query_stok_rendah))['total'];

// Transaksi terbaru
$query_transaksi_terbaru = "SELECT * FROM transaksi ORDER BY tanggal_transaksi DESC LIMIT 10";
$result_transaksi_terbaru = mysqli_query($conn, $query_transaksi_terbaru);

// Barang stok rendah
$query_barang_stok_rendah = "SELECT * FROM barang WHERE stok < 10 ORDER BY stok ASC LIMIT 5";
$result_barang_stok_rendah = mysqli_query($conn, $query_barang_stok_rendah);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Koperasi BPS Bangkalan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div style="padding: 0 1.5rem; margin-bottom: 2rem;">
                <h2 style="color: #F4F754; font-size: 1.5rem;">
                    🏪 Admin Panel
                </h2>
                <p style="font-size: 0.9rem; opacity: 0.9;">
                    Selamat datang, <?php echo $_SESSION['admin_name']; ?>
                </p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
                <li><a href="barang.php">📦 Manajemen Barang</a></li>
                <li><a href="kategori.php">🏷️ Kategori</a></li>
                <li><a href="transaksi.php">💳 Transaksi</a></li>
                <li><a href="anggota.php">👥 Anggota</a></li>
                <li><a href="laporan.php">📈 Laporan</a></li>
                <li><a href="pengumuman.php">📢 Pengumuman</a></li>
                <li><a href="pengaturan.php">⚙️ Pengaturan</a></li>
                <li><a href="../index.php" target="_blank">🏠 Lihat Website</a></li>
                <li><a href="logout.php" style="background: rgba(255,0,0,0.2);">🚪 Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h1 style="color: #4D58DB; margin-bottom: 2rem;">📊 Dashboard</h1>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Barang</div>
                    <div class="stat-value"><?php echo $total_barang; ?></div>
                    <p style="opacity: 0.8;">Produk terdaftar</p>
                </div>
                
                <div class="stat-card yellow">
                    <div class="stat-label">Total Anggota</div>
                    <div class="stat-value"><?php echo $total_anggota; ?></div>
                    <p style="opacity: 0.8;">Anggota koperasi</p>
                </div>
                
                <div class="stat-card">
                    <div class="stat-label">Transaksi Hari Ini</div>
                    <div class="stat-value"><?php echo $transaksi_hari_ini; ?></div>
                    <p style="opacity: 0.8;">Transaksi baru</p>
                </div>
                
                <div class="stat-card yellow">
                    <div class="stat-label">Pendapatan Hari Ini</div>
                    <div class="stat-value" style="font-size: 1.5rem;">
                        <?php echo format_rupiah($pendapatan_hari_ini); ?>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            <?php if ($transaksi_pending > 0): ?>
            <div class="alert alert-warning">
                ⚠️ Ada <strong><?php echo $transaksi_pending; ?> transaksi pending</strong> yang perlu diverifikasi!
                <a href="transaksi.php" class="btn btn-warning" style="margin-left: 1rem; padding: 0.5rem 1rem;">
                    Lihat Transaksi
                </a>
            </div>
            <?php endif; ?>
            
            <?php if ($stok_rendah > 0): ?>
            <div class="alert alert-danger">
                🚨 Ada <strong><?php echo $stok_rendah; ?> barang</strong> dengan stok rendah!
                <a href="barang.php" class="btn btn-danger" style="margin-left: 1rem; padding: 0.5rem 1rem;">
                    Cek Stok
                </a>
            </div>
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-top: 2rem;">
                <!-- Transaksi Terbaru -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">💳 Transaksi Terbaru</h2>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Pembeli</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result_transaksi_terbaru) > 0): ?>
                                <?php while ($trans = mysqli_fetch_assoc($result_transaksi_terbaru)): ?>
                                <tr>
                                    <td>#<?php echo $trans['id_transaksi']; ?></td>
                                    <td><?php echo $trans['nama_pembeli']; ?></td>
                                    <td><?php echo format_rupiah($trans['total_harga']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $trans['status']; ?>">
                                            <?php echo strtoupper($trans['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($trans['tanggal_transaksi'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">Belum ada transaksi</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div style="text-align: center; margin-top: 1rem;">
                        <a href="transaksi.php" class="btn btn-primary">Lihat Semua Transaksi</a>
                    </div>
                </div>

                <!-- Stok Rendah -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">⚠️ Stok Rendah</h2>
                    </div>
                    <?php if (mysqli_num_rows($result_barang_stok_rendah) > 0): ?>
                        <?php while ($barang = mysqli_fetch_assoc($result_barang_stok_rendah)): ?>
                        <div style="padding: 1rem; border-bottom: 1px solid #dee2e6;">
                            <div style="font-weight: bold; color: #4D58DB; margin-bottom: 0.3rem;">
                                <?php echo $barang['nama_barang']; ?>
                            </div>
                            <div style="color: #dc3545; font-size: 0.9rem;">
                                Stok: <?php echo $barang['stok']; ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <div style="text-align: center; margin-top: 1rem;">
                            <a href="barang.php" class="btn btn-warning">Kelola Stok</a>
                        </div>
                    <?php else: ?>
                        <p style="text-align: center; padding: 2rem; color: #666;">
                            Semua stok aman ✅
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
