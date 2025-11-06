<?php
require_once '../config/database.php';
require_once 'check_admin.php';

// Proses tambah anggota
if (isset($_POST['tambah_anggota'])) {
    $nama_lengkap = clean_input($_POST['nama_lengkap']);
    $nip = clean_input($_POST['nip']);
    $unit_kerja = clean_input($_POST['unit_kerja']);
    $no_telp = clean_input($_POST['no_telp']);
    $email = clean_input($_POST['email']);
    $alamat = clean_input($_POST['alamat']);
    
    $query = "INSERT INTO anggota (nama_lengkap, nip, unit_kerja, no_telp, email, alamat) 
              VALUES ('$nama_lengkap', '$nip', '$unit_kerja', '$no_telp', '$email', '$alamat')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Anggota berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan anggota!";
    }
}

// Proses edit anggota
if (isset($_POST['edit_anggota'])) {
    $id_anggota = clean_input($_POST['id_anggota']);
    $nama_lengkap = clean_input($_POST['nama_lengkap']);
    $nip = clean_input($_POST['nip']);
    $unit_kerja = clean_input($_POST['unit_kerja']);
    $no_telp = clean_input($_POST['no_telp']);
    $email = clean_input($_POST['email']);
    $alamat = clean_input($_POST['alamat']);
    
    $query = "UPDATE anggota SET 
              nama_lengkap = '$nama_lengkap',
              nip = '$nip',
              unit_kerja = '$unit_kerja',
              no_telp = '$no_telp',
              email = '$email',
              alamat = '$alamat'
              WHERE id_anggota = '$id_anggota'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Data anggota berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate data anggota!";
    }
}

// Proses hapus anggota
if (isset($_GET['hapus'])) {
    $id_anggota = clean_input($_GET['hapus']);
    $query = "DELETE FROM anggota WHERE id_anggota = '$id_anggota'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Anggota berhasil dihapus!";
    } else {
        $error = "Gagal menghapus anggota!";
    }
}

// Ambil data anggota
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$query_anggota = "SELECT * FROM anggota WHERE 1=1";

if ($search) {
    $query_anggota .= " AND (nama_lengkap LIKE '%$search%' OR nip LIKE '%$search%' OR unit_kerja LIKE '%$search%')";
}

$query_anggota .= " ORDER BY nama_lengkap";
$result_anggota = mysqli_query($conn, $query_anggota);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Anggota - Admin</title>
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
                <li><a href="anggota.php" class="active">👥 Anggota</a></li>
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
                <h1 style="color: #4D58DB;">👥 Manajemen Anggota</h1>
                <button onclick="showModal('tambahModal')" class="btn btn-primary">
                    ➕ Tambah Anggota
                </button>
            </div>

            <?php if (isset($success)): ?>
            <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-danger">❌ <?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Search -->
            <div class="card">
                <form method="GET">
                    <div style="display: grid; grid-template-columns: 1fr auto; gap: 1rem;">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari anggota (nama, NIP, unit kerja)..." value="<?php echo $search; ?>">
                        <button type="submit" class="btn btn-primary">🔍 Cari</button>
                    </div>
                </form>
            </div>

            <!-- Tabel Anggota -->
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lengkap</th>
                            <th>NIP</th>
                            <th>Unit Kerja</th>
                            <th>Kontak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result_anggota) > 0): ?>
                            <?php while ($anggota = mysqli_fetch_assoc($result_anggota)): ?>
                            <tr>
                                <td><?php echo $anggota['id_anggota']; ?></td>
                                <td><strong><?php echo $anggota['nama_lengkap']; ?></strong></td>
                                <td><?php echo $anggota['nip']; ?></td>
                                <td><?php echo $anggota['unit_kerja']; ?></td>
                                <td>
                                    <?php echo $anggota['no_telp']; ?><br>
                                    <small><?php echo $anggota['email']; ?></small>
                                </td>
                                <td>
                                    <button onclick='viewRiwayat(<?php echo $anggota['id_anggota']; ?>)' 
                                            class="btn btn-info" style="padding: 0.4rem 0.8rem;">
                                        📜 Riwayat
                                    </button>
                                    <button onclick='editAnggota(<?php echo json_encode($anggota); ?>)' 
                                            class="btn btn-warning" style="padding: 0.4rem 0.8rem;">
                                        ✏️ Edit
                                    </button>
                                    <a href="?hapus=<?php echo $anggota['id_anggota']; ?>" 
                                       onclick="return confirm('Hapus anggota ini?')"
                                       class="btn btn-danger" style="padding: 0.4rem 0.8rem;">
                                        🗑️ Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">Tidak ada data anggota</td>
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
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">➕ Tambah Anggota Baru</h2>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Unit Kerja</label>
                    <input type="text" name="unit_kerja" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telp" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" name="tambah_anggota" class="btn btn-primary" style="width: 100%;">
                    ✅ Simpan Anggota
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="hideModal('editModal')">&times;</span>
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">✏️ Edit Anggota</h2>
            <form method="POST">
                <input type="hidden" name="id_anggota" id="edit_id_anggota">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip" id="edit_nip" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Unit Kerja</label>
                    <input type="text" name="unit_kerja" id="edit_unit_kerja" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telp" id="edit_no_telp" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="edit_email" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" id="edit_alamat" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" name="edit_anggota" class="btn btn-primary" style="width: 100%;">
                    ✅ Update Anggota
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Riwayat -->
    <div id="riwayatModal" class="modal">
        <div class="modal-content" style="max-width: 900px;">
            <span class="close" onclick="hideModal('riwayatModal')">&times;</span>
            <h2 style="color: #4D58DB; margin-bottom: 1.5rem;">📜 Riwayat Transaksi Anggota</h2>
            <div id="riwayatContent"></div>
        </div>
    </div>

    <script>
        function showModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }
        
        function hideModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        function editAnggota(data) {
            document.getElementById('edit_id_anggota').value = data.id_anggota;
            document.getElementById('edit_nama_lengkap').value = data.nama_lengkap;
            document.getElementById('edit_nip').value = data.nip || '';
            document.getElementById('edit_unit_kerja').value = data.unit_kerja || '';
            document.getElementById('edit_no_telp').value = data.no_telp || '';
            document.getElementById('edit_email').value = data.email || '';
            document.getElementById('edit_alamat').value = data.alamat || '';
            showModal('editModal');
        }
        
        function viewRiwayat(id) {
            fetch(`get_riwayat_anggota.php?id=${id}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('riwayatContent').innerHTML = data;
                    showModal('riwayatModal');
                });
        }
        
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
