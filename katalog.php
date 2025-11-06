<?php
require_once 'config/database.php';

// Ambil pengaturan koperasi
$query_setting = "SELECT * FROM pengaturan LIMIT 1";
$result_setting = mysqli_query($conn, $query_setting);
$setting = mysqli_fetch_assoc($result_setting);

// Ambil kategori
$query_kategori = "SELECT * FROM kategori ORDER BY nama_kategori";
$result_kategori = mysqli_query($conn, $query_kategori);

// Filter kategori
$filter_kategori = isset($_GET['kategori']) ? clean_input($_GET['kategori']) : '';
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';

// Query barang
$query_barang = "SELECT b.*, k.nama_kategori FROM barang b 
                 LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                 WHERE b.stok > 0";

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
    <title>Katalog Barang - <?php echo $setting['nama_koperasi']; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .filter-section {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 1rem;
            align-items: end;
        }
        
        .category-pills {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }
        
        .category-pill {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            text-decoration: none;
            background: #f0f0f0;
            color: #2c3e50;
            transition: all 0.3s;
        }
        
        .category-pill:hover,
        .category-pill.active {
            background: #4D58DB;
            color: white;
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

    <div class="container">
        <h1 style="color: #4D58DB; margin-bottom: 1rem;">🛍️ Katalog Barang</h1>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="">
                <div class="filter-grid">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Cari Barang</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Masukkan nama barang..." 
                               value="<?php echo $search; ?>">
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="">Semua Kategori</option>
                            <?php 
                            mysqli_data_seek($result_kategori, 0);
                            while ($kat = mysqli_fetch_assoc($result_kategori)): 
                            ?>
                            <option value="<?php echo $kat['id_kategori']; ?>" 
                                    <?php echo ($filter_kategori == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                <?php echo $kat['nama_kategori']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">🔍 Cari</button>
                </div>
            </form>
            
            <!-- Category Pills -->
            <div class="category-pills">
                <a href="katalog.php" class="category-pill <?php echo (!$filter_kategori) ? 'active' : ''; ?>">
                    Semua
                </a>
                <?php 
                mysqli_data_seek($result_kategori, 0);
                while ($kat = mysqli_fetch_assoc($result_kategori)): 
                ?>
                <a href="?kategori=<?php echo $kat['id_kategori']; ?>" 
                   class="category-pill <?php echo ($filter_kategori == $kat['id_kategori']) ? 'active' : ''; ?>">
                    <?php echo $kat['nama_kategori']; ?>
                </a>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Product Grid -->
        <?php if (mysqli_num_rows($result_barang) > 0): ?>
        <div class="product-grid">
            <?php while ($barang = mysqli_fetch_assoc($result_barang)): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if ($barang['gambar'] && file_exists('assets/images/' . $barang['gambar'])): ?>
                        <img src="assets/images/<?php echo $barang['gambar']; ?>" 
                             alt="<?php echo $barang['nama_barang']; ?>"
                             style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        📦
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <div class="product-name"><?php echo $barang['nama_barang']; ?></div>
                    <div style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">
                        <?php echo $barang['nama_kategori']; ?>
                    </div>
                    <?php if ($barang['deskripsi']): ?>
                    <p style="font-size: 0.9rem; color: #666; margin-bottom: 0.5rem;">
                        <?php echo substr($barang['deskripsi'], 0, 50); ?>...
                    </p>
                    <?php endif; ?>
                    <div class="product-price"><?php echo format_rupiah($barang['harga']); ?></div>
                    <div class="product-stock">Stok: <?php echo $barang['stok']; ?> tersedia</div>
                    <button onclick="addToCart(<?php echo $barang['id_barang']; ?>, '<?php echo addslashes($barang['nama_barang']); ?>', <?php echo $barang['harga']; ?>, <?php echo $barang['stok']; ?>)" 
                            class="btn btn-primary" style="width: 100%;">
                        🛒 Tambah ke Keranjang
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="card" style="text-align: center; padding: 3rem;">
            <h3>Tidak ada barang yang ditemukan</h3>
            <p>Coba ubah filter atau kata kunci pencarian Anda</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; 2025 <?php echo $setting['nama_koperasi']; ?>. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Cart functions
        function addToCart(id, name, price, stock) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            // Check if item already in cart
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                if (existingItem.quantity < stock) {
                    existingItem.quantity++;
                    alert('Jumlah barang di keranjang ditambah!');
                } else {
                    alert('Stok tidak mencukupi!');
                    return;
                }
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    quantity: 1,
                    stock: stock
                });
                alert('Barang berhasil ditambahkan ke keranjang!');
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
        }
        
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
