<?php
require_once '../config/database.php';
require_once 'check_admin.php';

// Filter
$bulan = isset($_GET['bulan']) ? clean_input($_GET['bulan']) : date('m');
$tahun = isset($_GET['tahun']) ? clean_input($_GET['tahun']) : date('Y');

// Statistik bulan ini
$query_total_transaksi = "SELECT COUNT(*) as total FROM transaksi 
                          WHERE MONTH(tanggal_transaksi) = '$bulan' 
                          AND YEAR(tanggal_transaksi) = '$tahun'
                          AND status != 'dibatalkan'";
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn, $query_total_transaksi))['total'];

$query_total_pendapatan = "SELECT SUM(total_harga) as total FROM transaksi 
                           WHERE MONTH(tanggal_transaksi) = '$bulan' 
                           AND YEAR(tanggal_transaksi) = '$tahun'
                           AND status != 'dibatalkan'";
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, $query_total_pendapatan))['total'] ?? 0;

// Transaksi per hari
$query_per_hari = "SELECT DATE(tanggal_transaksi) as tanggal, 
                   COUNT(*) as jumlah_transaksi, 
                   SUM(total_harga) as total_pendapatan
                   FROM transaksi 
                   WHERE MONTH(tanggal_transaksi) = '$bulan' 
                   AND YEAR(tanggal_transaksi) = '$tahun'
                   AND status != 'dibatalkan'
                   GROUP BY DATE(tanggal_transaksi)
                   ORDER BY tanggal DESC";
$result_per_hari = mysqli_query($conn, $query_per_hari);

// Barang terlaris
$query_terlaris = "SELECT dt.nama_barang, SUM(dt.jumlah) as total_terjual, 
                   SUM(dt.subtotal) as total_pendapatan
                   FROM detail_transaksi dt
                   JOIN transaksi t ON dt.id_transaksi = t.id_transaksi
                   WHERE MONTH(t.tanggal_transaksi) = '$bulan' 
                   AND YEAR(t.tanggal_transaksi) = '$tahun'
                   AND t.status != 'dibatalkan'
                   GROUP BY dt.nama_barang
                   ORDER BY total_terjual DESC
                   LIMIT 10";
$result_terlaris = mysqli_query($conn, $query_terlaris);

// Metode pembayaran
$query_metode = "SELECT metode_pembayaran, COUNT(*) as jumlah, SUM(total_harga) as total
                 FROM transaksi
                 WHERE MONTH(tanggal_transaksi) = '$bulan' 
                 AND YEAR(tanggal_transaksi) = '$tahun'
                 AND status != 'dibatalkan'
                 GROUP BY metode_pembayaran";
$result_metode = mysqli_query($conn, $query_metode);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div style="padding: 0 1.5rem; margin-bottom: 2rem;">
                <h2 style="color: #F4F754; font-size: 1.5rem;">🏪 Admin Panel</h2>
                <p style="font-size: 0.9rem; opacity: 0.9;"><?php echo $_SESSION['admin_name']; ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="barang.php">📦 Manajemen Barang</a></li>
                <li><a href="kategori.php">🏷️ Kategori</a></li>
                <li><a href="transaksi.php">💳 Transaksi</a></li>
                <li><a href="anggota.php">👥 Anggota</a></li>
                <li><a href="laporan.php" class="active">📈 Laporan</a></li>
                <li><a href="pengumuman.php">📢 Pengumuman</a></li>
                <li><a href="pengaturan.php">⚙️ Pengaturan</a></li>
                <li><a href="../index.php" target="_blank">🏠 Lihat Website</a></li>
                <li><a href="logout.php" style="background: rgba(255,0,0,0.2);">🚪 Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h1 style="color: #4D58DB; margin-bottom: 2rem;">📈 Laporan Keuangan</h1>

            <!-- Filter -->
            <div class="card">
                <form method="GET">
                    <div style="display: grid; grid-template-columns: 1fr 1fr auto auto; gap: 1rem; align-items: end;">
                        <div class="form-group" style="margin: 0;">
                            <label class="form-label">Bulan</label>
                            <select name="bulan" class="form-control">
                                <?php
                                $bulan_names = [
                                    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                                ];
                                for ($i = 1; $i <= 12; $i++) {
                                    $selected = ($bulan == $i) ? 'selected' : '';
                                    echo "<option value='$i' $selected>{$bulan_names[$i]}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group" style="margin: 0;">
                            <label class="form-label">Tahun</label>
                            <select name="tahun" class="form-control">
                                <?php
                                $current_year = date('Y');
                                for ($i = $current_year - 2; $i <= $current_year; $i++) {
                                    $selected = ($tahun == $i) ? 'selected' : '';
                                    echo "<option value='$i' $selected>$i</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">🔍 Tampilkan</button>
                        <a href="export_excel.php?bulan=<?php echo $bulan; ?>&tahun=<?php echo $tahun; ?>" 
                           class="btn btn-success">
                            📥 Download Excel
                        </a>
                    </div>
                </form>
            </div>

            <!-- Summary Stats -->
            <div class="stats-grid" style="grid-template-columns: repeat(2, 1fr);">
                <div class="stat-card">
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-value"><?php echo $total_transaksi; ?></div>
                    <p style="opacity: 0.8;">
                        <?php echo $bulan_names[$bulan]; ?> <?php echo $tahun; ?>
                    </p>
                </div>
                
                <div class="stat-card yellow">
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value" style="font-size: 1.8rem;">
                        <?php echo format_rupiah($total_pendapatan); ?>
                    </div>
                    <p style="opacity: 0.8;">
                        <?php echo $bulan_names[$bulan]; ?> <?php echo $tahun; ?>
                    </p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Transaksi Per Hari -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">📅 Transaksi Per Hari</h2>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Transaksi</th>
                                <th>Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result_per_hari) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result_per_hari)): ?>
                                <tr>
                                    <td><?php echo format_tanggal($row['tanggal']); ?></td>
                                    <td><?php echo $row['jumlah_transaksi']; ?></td>
                                    <td><?php echo format_rupiah($row['total_pendapatan']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" style="text-align: center;">Tidak ada data</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Metode Pembayaran -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">💳 Metode Pembayaran</h2>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Metode</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $metode_names = [
                                'tunai' => '💵 Tunai',
                                'scan_barcode' => '📱 Scan Barcode',
                                'potong_gaji' => '💳 Potong Gaji'
                            ];
                            if (mysqli_num_rows($result_metode) > 0): 
                            ?>
                                <?php while ($row = mysqli_fetch_assoc($result_metode)): ?>
                                <tr>
                                    <td><?php echo $metode_names[$row['metode_pembayaran']]; ?></td>
                                    <td><?php echo $row['jumlah']; ?></td>
                                    <td><?php echo format_rupiah($row['total']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" style="text-align: center;">Tidak ada data</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Barang Terlaris -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">🏆 Top 10 Barang Terlaris</h2>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Barang</th>
                            <th>Total Terjual</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if (mysqli_num_rows($result_terlaris) > 0):
                            $rank = 1;
                            while ($row = mysqli_fetch_assoc($result_terlaris)): 
                        ?>
                        <tr>
                            <td>
                                <?php 
                                if ($rank == 1) echo "🥇";
                                elseif ($rank == 2) echo "🥈";
                                elseif ($rank == 3) echo "🥉";
                                else echo $rank;
                                ?>
                            </td>
                            <td><?php echo $row['nama_barang']; ?></td>
                            <td><?php echo $row['total_terjual']; ?> item</td>
                            <td><?php echo format_rupiah($row['total_pendapatan']); ?></td>
                        </tr>
                        <?php 
                            $rank++;
                            endwhile; 
                        else: 
                        ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">Tidak ada data</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
