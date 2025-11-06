<?php
require_once '../config/database.php';
require_once 'check_admin.php';

// Update status transaksi
if (isset($_POST['update_status'])) {
    $id_transaksi = clean_input($_POST['id_transaksi']);
    $status = clean_input($_POST['status']);
    $keterangan = clean_input($_POST['keterangan']);
    
    $query = "UPDATE transaksi SET status = '$status', keterangan = '$keterangan' 
              WHERE id_transaksi = '$id_transaksi'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Status transaksi berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate status!";
    }
}

// Filter
$filter_status = isset($_GET['status']) ? clean_input($_GET['status']) : '';
$filter_tanggal = isset($_GET['tanggal']) ? clean_input($_GET['tanggal']) : '';
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';

// Query transaksi
$query_transaksi = "SELECT * FROM transaksi WHERE 1=1";

if ($filter_status) {
    $query_transaksi .= " AND status = '$filter_status'";
}

if ($filter_tanggal) {
    $query_transaksi .= " AND DATE(tanggal_transaksi) = '$filter_tanggal'";
}

if ($search) {
    $query_transaksi .= " AND (nama_pembeli LIKE '%$search%' OR id_transaksi LIKE '%$search%')";
}

$query_transaksi .= " ORDER BY tanggal_transaksi DESC";
$result_transaksi = mysqli_query($conn, $query_transaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Transaksi - Admin</title>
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
                <li><a href="transaksi.php" class="active">💳 Transaksi</a></li>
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
            <h1 style="color: #4D58DB; margin-bottom: 2rem;">💳 Manajemen Transaksi</h1>

            <?php if (isset($success)): ?>
            <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-danger">❌ <?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Filter -->
            <div class="card">
                <form method="GET">
                    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 1rem;">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama/ID transaksi..." value="<?php echo $search; ?>">
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="pending" <?php echo ($filter_status == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="proses" <?php echo ($filter_status == 'proses') ? 'selected' : ''; ?>>Proses</option>
                            <option value="selesai" <?php echo ($filter_status == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                            <option value="dibatalkan" <?php echo ($filter_status == 'dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                        </select>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo $filter_tanggal; ?>">
                        <button type="submit" class="btn btn-primary">🔍 Filter</button>
                    </div>
                </form>
            </div>

            <!-- Tabel Transaksi -->
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pembeli</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result_transaksi) > 0): ?>
                            <?php while ($trans = mysqli_fetch_assoc($result_transaksi)): ?>
                            <tr>
                                <td>#<?php echo $trans['id_transaksi']; ?></td>
                                <td><?php echo $trans['nama_pembeli']; ?></td>
                                <td><strong><?php echo format_rupiah($trans['total_harga']); ?></strong></td>
                                <td>
                                    <?php
                                    $metode = [
                                        'tunai' => '💵 Tunai',
                                        'scan_barcode' => '📱 Scan Barcode',
                                        'potong_gaji' => '💳 Potong Gaji'
                                    ];
                                    echo $metode[$trans['metode_pembayaran']];
                                    ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?php echo $trans['status']; ?>">
                                        <?php echo strtoupper($trans['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo format_tanggal($trans['tanggal_transaksi']); ?></td>
                                <td>
                                    <button onclick='viewDetail(<?php echo $trans['id_transaksi']; ?>)' 
                                            class="btn btn-info" style="padding: 0.4rem 0.8rem;">
                                        👁️ Detail
                                    </button>
                                    <button onclick='updateStatus(<?php echo json_encode($trans); ?>)' 
                                            class="btn btn-warning" style="padding: 0.4rem 0.8rem;">
                                        ✏️ Status
                                    </button>
                                    <a href="cetak_nota.php?id=<?php echo $trans['id_transaksi']; ?>" 
                                       target="_blank" class="btn btn-primary" style="padding: 0.4rem 0.8rem;">
                                        🖨️ Cetak
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">Tidak ada data transaksi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal Detail -->
    <div id="detailModal" class="modal">
        <div class="modal-content" style="max-width: 800px;">
            <span class="close" onclick="hideModal('detailModal')">&times;</span>
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">📋 Detail Transaksi</h2>
            <div id="detailContent"></div>
        </div>
    </div>

    <!-- Modal Update Status -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="hideModal('statusModal')">&times;</span>
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">✏️ Update Status Transaksi</h2>
            <form method="POST">
                <input type="hidden" name="id_transaksi" id="status_id_transaksi">
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" id="status_status" class="form-control" required>
                        <option value="pending">Pending</option>
                        <option value="proses">Proses</option>
                        <option value="selesai">Selesai</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" id="status_keterangan" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" name="update_status" class="btn btn-primary" style="width: 100%;">
                    ✅ Update Status
                </button>
            </form>
        </div>
    </div>

    <script>
        function showModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }
        
        function hideModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        function viewDetail(id) {
            // Fetch detail via AJAX
            fetch(`get_transaksi_detail.php?id=${id}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('detailContent').innerHTML = data;
                    showModal('detailModal');
                });
        }
        
        function updateStatus(data) {
            document.getElementById('status_id_transaksi').value = data.id_transaksi;
            document.getElementById('status_status').value = data.status;
            document.getElementById('status_keterangan').value = data.keterangan || '';
            showModal('statusModal');
        }
        
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
