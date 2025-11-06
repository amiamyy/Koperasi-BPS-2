<?php
require_once '../config/database.php';
require_once 'check_admin.php';

// Proses tambah pengumuman
if (isset($_POST['tambah_pengumuman'])) {
    $judul = clean_input($_POST['judul']);
    $isi = clean_input($_POST['isi']);
    $status = clean_input($_POST['status']);
    
    $query = "INSERT INTO pengumuman (judul, isi, status) VALUES ('$judul', '$isi', '$status')";
    if (mysqli_query($conn, $query)) {
        $success = "Pengumuman berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan pengumuman!";
    }
}

// Proses edit pengumuman
if (isset($_POST['edit_pengumuman'])) {
    $id_pengumuman = clean_input($_POST['id_pengumuman']);
    $judul = clean_input($_POST['judul']);
    $isi = clean_input($_POST['isi']);
    $status = clean_input($_POST['status']);
    
    $query = "UPDATE pengumuman SET judul = '$judul', isi = '$isi', status = '$status' 
              WHERE id_pengumuman = '$id_pengumuman'";
    if (mysqli_query($conn, $query)) {
        $success = "Pengumuman berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate pengumuman!";
    }
}

// Proses hapus pengumuman
if (isset($_GET['hapus'])) {
    $id_pengumuman = clean_input($_GET['hapus']);
    $query = "DELETE FROM pengumuman WHERE id_pengumuman = '$id_pengumuman'";
    if (mysqli_query($conn, $query)) {
        $success = "Pengumuman berhasil dihapus!";
    } else {
        $error = "Gagal menghapus pengumuman!";
    }
}

// Ambil data pengumuman
$query_pengumuman = "SELECT * FROM pengumuman ORDER BY tanggal_posting DESC";
$result_pengumuman = mysqli_query($conn, $query_pengumuman);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengumuman - Admin</title>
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
                <li><a href="laporan.php">📈 Laporan</a></li>
                <li><a href="pengumuman.php" class="active">📢 Pengumuman</a></li>
                <li><a href="pengaturan.php">⚙️ Pengaturan</a></li>
                <li><a href="../index.php" target="_blank">🏠 Lihat Website</a></li>
                <li><a href="logout.php" style="background: rgba(255,0,0,0.2);">🚪 Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1 style="color: #4D58DB;">📢 Manajemen Pengumuman</h1>
                <button onclick="showModal('tambahModal')" class="btn btn-primary">➕ Tambah Pengumuman</button>
            </div>

            <?php if (isset($success)): ?>
            <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-danger">❌ <?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Daftar Pengumuman -->
            <?php while ($pengumuman = mysqli_fetch_assoc($result_pengumuman)): ?>
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div style="flex: 1;">
                        <h3 style="color: #4D58DB; margin-bottom: 0.5rem;">
                            <?php echo $pengumuman['judul']; ?>
                        </h3>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">
                            📅 <?php echo format_tanggal($pengumuman['tanggal_posting']); ?>
                        </p>
                        <p style="white-space: pre-wrap;"><?php echo $pengumuman['isi']; ?></p>
                    </div>
                    <div style="margin-left: 1rem;">
                        <span class="badge <?php echo ($pengumuman['status'] == 'aktif') ? 'badge-selesai' : 'badge-dibatalkan'; ?>">
                            <?php echo strtoupper($pengumuman['status']); ?>
                        </span>
                        <div style="margin-top: 1rem;">
                            <button onclick='editPengumuman(<?php echo json_encode($pengumuman); ?>)' 
                                    class="btn btn-warning" style="padding: 0.5rem 1rem; display: block; margin-bottom: 0.5rem;">
                                ✏️ Edit
                            </button>
                            <a href="?hapus=<?php echo $pengumuman['id_pengumuman']; ?>" 
                               onclick="return confirm('Hapus pengumuman ini?')"
                               class="btn btn-danger" style="padding: 0.5rem 1rem;">
                                🗑️ Hapus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>

            <?php if (mysqli_num_rows($result_pengumuman) == 0): ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <h3>Belum ada pengumuman</h3>
                <p>Klik tombol "Tambah Pengumuman" untuk membuat pengumuman baru</p>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Modal Tambah -->
    <div id="tambahModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="hideModal('tambahModal')">&times;</span>
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">➕ Tambah Pengumuman</h2>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Judul *</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Isi Pengumuman *</label>
                    <textarea name="isi" class="form-control" rows="6" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="aktif">Aktif (Tampil di website)</option>
                        <option value="nonaktif">Non-Aktif (Tidak tampil)</option>
                    </select>
                </div>
                <button type="submit" name="tambah_pengumuman" class="btn btn-primary" style="width: 100%;">
                    ✅ Posting Pengumuman
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="hideModal('editModal')">&times;</span>
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">✏️ Edit Pengumuman</h2>
            <form method="POST">
                <input type="hidden" name="id_pengumuman" id="edit_id_pengumuman">
                <div class="form-group">
                    <label class="form-label">Judul *</label>
                    <input type="text" name="judul" id="edit_judul" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Isi Pengumuman *</label>
                    <textarea name="isi" id="edit_isi" class="form-control" rows="6" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" id="edit_status" class="form-control" required>
                        <option value="aktif">Aktif (Tampil di website)</option>
                        <option value="nonaktif">Non-Aktif (Tidak tampil)</option>
                    </select>
                </div>
                <button type="submit" name="edit_pengumuman" class="btn btn-primary" style="width: 100%;">
                    ✅ Update Pengumuman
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
        
        function editPengumuman(data) {
            document.getElementById('edit_id_pengumuman').value = data.id_pengumuman;
            document.getElementById('edit_judul').value = data.judul;
            document.getElementById('edit_isi').value = data.isi;
            document.getElementById('edit_status').value = data.status;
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
