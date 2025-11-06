<?php
require_once '../config/database.php';
require_once 'check_admin.php';

// Proses update pengaturan
if (isset($_POST['update_pengaturan'])) {
    $nama_koperasi = clean_input($_POST['nama_koperasi']);
    $alamat = clean_input($_POST['alamat']);
    $no_telp = clean_input($_POST['no_telp']);
    $email = clean_input($_POST['email']);
    $jam_buka = clean_input($_POST['jam_buka']);
    $deskripsi = clean_input($_POST['deskripsi']);
    
    $query = "UPDATE pengaturan SET 
              nama_koperasi = '$nama_koperasi',
              alamat = '$alamat',
              no_telp = '$no_telp',
              email = '$email',
              jam_buka = '$jam_buka',
              deskripsi = '$deskripsi'
              WHERE id_setting = 1";
    
    if (mysqli_query($conn, $query)) {
        $success = "Pengaturan berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate pengaturan!";
    }
}

// Ambil data pengaturan
$query_setting = "SELECT * FROM pengaturan LIMIT 1";
$result_setting = mysqli_query($conn, $query_setting);
$setting = mysqli_fetch_assoc($result_setting);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Admin</title>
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
                <li><a href="pengumuman.php">📢 Pengumuman</a></li>
                <li><a href="pengaturan.php" class="active">⚙️ Pengaturan</a></li>
                <li><a href="../index.php" target="_blank">🏠 Lihat Website</a></li>
                <li><a href="logout.php" style="background: rgba(255,0,0,0.2);">🚪 Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h1 style="color: #4D58DB; margin-bottom: 2rem;">⚙️ Pengaturan Website</h1>

            <?php if (isset($success)): ?>
            <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-danger">❌ <?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Informasi Koperasi</h2>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Nama Koperasi *</label>
                        <input type="text" name="nama_koperasi" class="form-control" 
                               value="<?php echo $setting['nama_koperasi']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Alamat *</label>
                        <textarea name="alamat" class="form-control" rows="3" required><?php echo $setting['alamat']; ?></textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label class="form-label">No. Telepon *</label>
                            <input type="text" name="no_telp" class="form-control" 
                                   value="<?php echo $setting['no_telp']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo $setting['email']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Jam Operasional *</label>
                        <input type="text" name="jam_buka" class="form-control" 
                               value="<?php echo $setting['jam_buka']; ?>" 
                               placeholder="Contoh: Senin - Jumat: 08.00 - 16.00 WIB" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Deskripsi Koperasi *</label>
                        <textarea name="deskripsi" class="form-control" rows="5" required><?php echo $setting['deskripsi']; ?></textarea>
                        <small style="color: #666;">Deskripsi akan ditampilkan di halaman beranda</small>
                    </div>
                    
                    <button type="submit" name="update_pengaturan" class="btn btn-primary" style="font-size: 1.1rem;">
                        💾 Simpan Pengaturan
                    </button>
                </form>
            </div>

            <!-- Info Admin -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Informasi Admin</h2>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <strong>Username:</strong> <?php echo $_SESSION['admin_username']; ?>
                    </div>
                    <div>
                        <strong>Nama:</strong> <?php echo $_SESSION['admin_name']; ?>
                    </div>
                </div>
                <div style="margin-top: 1.5rem;">
                    <p style="color: #666; font-size: 0.9rem;">
                        💡 Untuk mengubah password atau menambah admin baru, silakan hubungi developer sistem.
                    </p>
                </div>
            </div>

            <!-- System Info -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Informasi Sistem</h2>
                </div>
                <table class="table">
                    <tr>
                        <td><strong>Nama Sistem</strong></td>
                        <td>Sistem Koperasi BPS Bangkalan</td>
                    </tr>
                    <tr>
                        <td><strong>Versi</strong></td>
                        <td>1.0.0</td>
                    </tr>
                    <tr>
                        <td><strong>Database</strong></td>
                        <td>MySQL - koperasi_bps</td>
                    </tr>
                    <tr>
                        <td><strong>Server</strong></td>
                        <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>PHP Version</strong></td>
                        <td><?php echo phpversion(); ?></td>
                    </tr>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
