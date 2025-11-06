<?php
require_once '../config/database.php';
require_once 'check_admin.php';

// Proses tambah kategori
if (isset($_POST['tambah_kategori'])) {
    $nama_kategori = clean_input($_POST['nama_kategori']);
    $deskripsi = clean_input($_POST['deskripsi']);
    
    $query = "INSERT INTO kategori (nama_kategori, deskripsi) VALUES ('$nama_kategori', '$deskripsi')";
    if (mysqli_query($conn, $query)) {
        $success = "Kategori berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan kategori!";
    }
}

// Proses edit kategori
if (isset($_POST['edit_kategori'])) {
    $id_kategori = clean_input($_POST['id_kategori']);
    $nama_kategori = clean_input($_POST['nama_kategori']);
    $deskripsi = clean_input($_POST['deskripsi']);
    
    $query = "UPDATE kategori SET nama_kategori = '$nama_kategori', deskripsi = '$deskripsi' 
              WHERE id_kategori = '$id_kategori'";
    if (mysqli_query($conn, $query)) {
        $success = "Kategori berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate kategori!";
    }
}

// Proses hapus kategori
if (isset($_GET['hapus'])) {
    $id_kategori = clean_input($_GET['hapus']);
    $query = "DELETE FROM kategori WHERE id_kategori = '$id_kategori'";
    if (mysqli_query($conn, $query)) {
        $success = "Kategori berhasil dihapus!";
    } else {
        $error = "Gagal menghapus kategori! Mungkin masih ada barang dengan kategori ini.";
    }
}

// Ambil data kategori
$query_kategori = "SELECT k.*, COUNT(b.id_barang) as jumlah_barang 
                   FROM kategori k 
                   LEFT JOIN barang b ON k.id_kategori = b.id_kategori 
                   GROUP BY k.id_kategori 
                   ORDER BY k.nama_kategori";
$result_kategori = mysqli_query($conn, $query_kategori);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - Admin</title>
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
                <li><a href="kategori.php" class="active">🏷️ Kategori</a></li>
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
                <h1 style="color: #4D58DB;">🏷️ Manajemen Kategori</h1>
                <button onclick="showModal('tambahModal')" class="btn btn-primary">➕ Tambah Kategori</button>
            </div>

            <?php if (isset($success)): ?>
            <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-danger">❌ <?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Tabel Kategori -->
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Barang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($kategori = mysqli_fetch_assoc($result_kategori)): ?>
                        <tr>
                            <td><?php echo $kategori['id_kategori']; ?></td>
                            <td><strong><?php echo $kategori['nama_kategori']; ?></strong></td>
                            <td><?php echo $kategori['deskripsi']; ?></td>
                            <td><?php echo $kategori['jumlah_barang']; ?> barang</td>
                            <td>
                                <button onclick='editKategori(<?php echo json_encode($kategori); ?>)' 
                                        class="btn btn-warning" style="padding: 0.5rem 1rem;">✏️ Edit</button>
                                <a href="?hapus=<?php echo $kategori['id_kategori']; ?>" 
                                   onclick="return confirm('Hapus kategori ini?')"
                                   class="btn btn-danger" style="padding: 0.5rem 1rem;">🗑️ Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal Tambah -->
    <div id="tambahModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="hideModal('tambahModal')">&times;</span>
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">➕ Tambah Kategori</h2>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Nama Kategori *</label>
                    <input type="text" name="nama_kategori" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" name="tambah_kategori" class="btn btn-primary" style="width: 100%;">
                    ✅ Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="hideModal('editModal')">&times;</span>
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">✏️ Edit Kategori</h2>
            <form method="POST">
                <input type="hidden" name="id_kategori" id="edit_id_kategori">
                <div class="form-group">
                    <label class="form-label">Nama Kategori *</label>
                    <input type="text" name="nama_kategori" id="edit_nama_kategori" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" name="edit_kategori" class="btn btn-primary" style="width: 100%;">
                    ✅ Update Kategori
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
        
        function editKategori(data) {
            document.getElementById('edit_id_kategori').value = data.id_kategori;
            document.getElementById('edit_nama_kategori').value = data.nama_kategori;
            document.getElementById('edit_deskripsi').value = data.deskripsi || '';
            showModal('editModal');
        }
        
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
