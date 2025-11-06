<?php
require_once '../config/database.php';
require_once 'check_admin.php';

// Proses tambah barang
if (isset($_POST['tambah_barang'])) {
    $id_kategori = clean_input($_POST['id_kategori']);
    $nama_barang = clean_input($_POST['nama_barang']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $harga = clean_input($_POST['harga']);
    $stok = clean_input($_POST['stok']);
    
    $query = "INSERT INTO barang (id_kategori, nama_barang, deskripsi, harga, stok) 
              VALUES ('$id_kategori', '$nama_barang', '$deskripsi', '$harga', '$stok')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Barang berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan barang!";
    }
}

// Proses edit barang
if (isset($_POST['edit_barang'])) {
    $id_barang = clean_input($_POST['id_barang']);
    $id_kategori = clean_input($_POST['id_kategori']);
    $nama_barang = clean_input($_POST['nama_barang']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $harga = clean_input($_POST['harga']);
    $stok = clean_input($_POST['stok']);
    
    $query = "UPDATE barang SET 
              id_kategori = '$id_kategori',
              nama_barang = '$nama_barang',
              deskripsi = '$deskripsi',
              harga = '$harga',
              stok = '$stok'
              WHERE id_barang = '$id_barang'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Barang berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate barang!";
    }
}

// Proses hapus barang
if (isset($_GET['hapus'])) {
    $id_barang = clean_input($_GET['hapus']);
    $query = "DELETE FROM barang WHERE id_barang = '$id_barang'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Barang berhasil dihapus!";
    } else {
        $error = "Gagal menghapus barang!";
    }
}

// Ambil data kategori
$query_kategori = "SELECT * FROM kategori ORDER BY nama_kategori";
$result_kategori = mysqli_query($conn, $query_kategori);

// Filter
$filter_kategori = isset($_GET['kategori']) ? clean_input($_GET['kategori']) : '';
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';

// Ambil data barang
$query_barang = "SELECT b.*, k.nama_kategori FROM barang b 
                 LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                 WHERE 1=1";

if ($filter_kategori) {
    $query_barang .= " AND b.id_kategori = '$filter_kategori'";
}

if ($search) {
    $query_barang .= " AND (b.nama_barang LIKE '%$search%' OR b.deskripsi LIKE '%$search%')";
}

$query_barang .= " ORDER BY b.nama_barang";
$result_barang = mysqli_query($conn, $query_barang);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Barang - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div style="padding: 0 1.5rem; margin-bottom: 2rem;">
                <h2 style="color: #F4F754; font-size: 1.5rem;">🏪 Admin Panel</h2>
                <p style="font-size: 0.9rem; opacity: 0.9;">
                    <?php echo $_SESSION['admin_name']; ?>
                </p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="barang.php" class="active">📦 Manajemen Barang</a></li>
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
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1 style="color: #4D58DB;">📦 Manajemen Barang</h1>
                <button onclick="showModal('tambahModal')" class="btn btn-primary">
                    ➕ Tambah Barang
                </button>
            </div>

            <?php if (isset($success)): ?>
            <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-danger">❌ <?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Filter -->
            <div class="card">
                <form method="GET">
                    <div style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 1rem;">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari barang..." value="<?php echo $search; ?>">
                        <select name="kategori" class="form-control">
                            <option value="">Semua Kategori</option>
                            <?php while ($kat = mysqli_fetch_assoc($result_kategori)): ?>
                            <option value="<?php echo $kat['id_kategori']; ?>" 
                                    <?php echo ($filter_kategori == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                <?php echo $kat['nama_kategori']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">🔍 Cari</button>
                    </div>
                </form>
            </div>

            <!-- Tabel Barang -->
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result_barang) > 0): ?>
                            <?php while ($barang = mysqli_fetch_assoc($result_barang)): ?>
                            <tr>
                                <td><?php echo $barang['id_barang']; ?></td>
                                <td>
                                    <strong><?php echo $barang['nama_barang']; ?></strong>
                                    <?php if ($barang['deskripsi']): ?>
                                    <br><small style="color: #666;"><?php echo substr($barang['deskripsi'], 0, 50); ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $barang['nama_kategori']; ?></td>
                                <td><?php echo format_rupiah($barang['harga']); ?></td>
                                <td>
                                    <span style="color: <?php echo $barang['stok'] < 10 ? '#dc3545' : '#28a745'; ?>; font-weight: bold;">
                                        <?php echo $barang['stok']; ?>
                                    </span>
                                </td>
                                <td>
                                    <button onclick='editBarang(<?php echo json_encode($barang); ?>)' 
                                            class="btn btn-warning" style="padding: 0.5rem 1rem;">
                                        ✏️ Edit
                                    </button>
                                    <a href="?hapus=<?php echo $barang['id_barang']; ?>" 
                                       onclick="return confirm('Hapus barang ini?')"
                                       class="btn btn-danger" style="padding: 0.5rem 1rem;">
                                        🗑️ Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">Tidak ada data barang</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal Tambah -->
    <div id="tambahModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="hideModal('tambahModal')">&times;</span>
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">➕ Tambah Barang Baru</h2>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Nama Barang *</label>
                    <input type="text" name="nama_barang" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori *</label>
                    <select name="id_kategori" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        <?php 
                        mysqli_data_seek($result_kategori, 0);
                        while ($kat = mysqli_fetch_assoc($result_kategori)): 
                        ?>
                        <option value="<?php echo $kat['id_kategori']; ?>">
                            <?php echo $kat['nama_kategori']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga *</label>
                    <input type="number" name="harga" class="form-control" required min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Stok *</label>
                    <input type="number" name="stok" class="form-control" required min="0">
                </div>
                <button type="submit" name="tambah_barang" class="btn btn-primary" style="width: 100%;">
                    ✅ Simpan Barang
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="hideModal('editModal')">&times;</span>
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">✏️ Edit Barang</h2>
            <form method="POST" id="editForm">
                <input type="hidden" name="id_barang" id="edit_id_barang">
                <div class="form-group">
                    <label class="form-label">Nama Barang *</label>
                    <input type="text" name="nama_barang" id="edit_nama_barang" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori *</label>
                    <select name="id_kategori" id="edit_id_kategori" class="form-control" required>
                        <?php 
                        mysqli_data_seek($result_kategori, 0);
                        while ($kat = mysqli_fetch_assoc($result_kategori)): 
                        ?>
                        <option value="<?php echo $kat['id_kategori']; ?>">
                            <?php echo $kat['nama_kategori']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga *</label>
                    <input type="number" name="harga" id="edit_harga" class="form-control" required min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Stok *</label>
                    <input type="number" name="stok" id="edit_stok" class="form-control" required min="0">
                </div>
                <button type="submit" name="edit_barang" class="btn btn-primary" style="width: 100%;">
                    ✅ Update Barang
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
        
        function editBarang(data) {
            document.getElementById('edit_id_barang').value = data.id_barang;
            document.getElementById('edit_nama_barang').value = data.nama_barang;
            document.getElementById('edit_id_kategori').value = data.id_kategori;
            document.getElementById('edit_deskripsi').value = data.deskripsi || '';
            document.getElementById('edit_harga').value = data.harga;
            document.getElementById('edit_stok').value = data.stok;
            showModal('editModal');
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
