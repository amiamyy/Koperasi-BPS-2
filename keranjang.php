<?php
require_once 'config/database.php';

// Ambil pengaturan koperasi
$query_setting = "SELECT * FROM pengaturan LIMIT 1";
$result_setting = mysqli_query($conn, $query_setting);
$setting = mysqli_fetch_assoc($result_setting);

// Proses checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['checkout'])) {
    $nama_pembeli = clean_input($_POST['nama_pembeli']);
    $metode_pembayaran = clean_input($_POST['metode_pembayaran']);
    $cart_data = $_POST['cart_data'];
    
    if ($nama_pembeli && $cart_data) {
        $cart = json_decode($cart_data, true);
        $total_harga = 0;
        
        // Hitung total
        foreach ($cart as $item) {
            $total_harga += $item['price'] * $item['quantity'];
        }
        
        // Cek apakah anggota ada
        $query_anggota = "SELECT id_anggota FROM anggota WHERE nama_lengkap LIKE '%$nama_pembeli%' LIMIT 1";
        $result_anggota = mysqli_query($conn, $query_anggota);
        $id_anggota = NULL;
        
        if (mysqli_num_rows($result_anggota) > 0) {
            $anggota = mysqli_fetch_assoc($result_anggota);
            $id_anggota = $anggota['id_anggota'];
        }
        
        // Insert transaksi
        $query_transaksi = "INSERT INTO transaksi (id_anggota, nama_pembeli, total_harga, metode_pembayaran, status) 
                           VALUES ('$id_anggota', '$nama_pembeli', '$total_harga', '$metode_pembayaran', 'pending')";
        
        if (mysqli_query($conn, $query_transaksi)) {
            $id_transaksi = mysqli_insert_id($conn);
            
            // Insert detail transaksi dan update stok
            foreach ($cart as $item) {
                $id_barang = $item['id'];
                $nama_barang = $item['name'];
                $harga = $item['price'];
                $jumlah = $item['quantity'];
                $subtotal = $harga * $jumlah;
                
                // Insert detail
                $query_detail = "INSERT INTO detail_transaksi (id_transaksi, id_barang, nama_barang, harga, jumlah, subtotal) 
                                VALUES ('$id_transaksi', '$id_barang', '$nama_barang', '$harga', '$jumlah', '$subtotal')";
                mysqli_query($conn, $query_detail);
                
                // Update stok
                $query_update_stok = "UPDATE barang SET stok = stok - $jumlah WHERE id_barang = $id_barang";
                mysqli_query($conn, $query_update_stok);
            }
            
            $success_message = "Pesanan berhasil dibuat! Nomor transaksi: #$id_transaksi. Silakan hubungi petugas koperasi untuk pengambilan barang.";
            $clear_cart = true;
        } else {
            $error_message = "Gagal membuat pesanan. Silakan coba lagi.";
        }
    } else {
        $error_message = "Mohon lengkapi data checkout.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - <?php echo $setting['nama_koperasi']; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr auto auto auto;
            gap: 1rem;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .quantity-controls {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border: none;
            background: #4D58DB;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .quantity-btn:hover {
            background: #3d48bb;
        }
        
        .checkout-section {
            position: sticky;
            top: 100px;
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
        <?php if (isset($success_message)): ?>
        <div class="alert alert-success">
            ✅ <?php echo $success_message; ?>
        </div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
        <div class="alert alert-danger">
            ❌ <?php echo $error_message; ?>
        </div>
        <?php endif; ?>
        
        <h1 style="color: #4D58DB; margin-bottom: 1rem;">🛒 Keranjang Belanja</h1>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <!-- Cart Items -->
            <div>
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Daftar Barang</h2>
                    </div>
                    <div id="cart-items">
                        <div style="text-align: center; padding: 3rem; color: #666;">
                            <p style="font-size: 3rem;">🛒</p>
                            <p>Keranjang belanja Anda kosong</p>
                            <a href="katalog.php" class="btn btn-primary" style="margin-top: 1rem;">
                                Mulai Belanja
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Checkout Section -->
            <div>
                <div class="card checkout-section">
                    <div class="card-header">
                        <h2 class="card-title">Checkout</h2>
                    </div>
                    
                    <form method="POST" id="checkout-form">
                        <div class="form-group">
                            <label class="form-label">Nama Pembeli *</label>
                            <input type="text" name="nama_pembeli" class="form-control" 
                                   placeholder="Masukkan nama lengkap" required>
                            <small style="color: #666; display: block; margin-top: 0.3rem;">
                                Cukup masukkan nama Anda
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Metode Pembayaran *</label>
                            <select name="metode_pembayaran" class="form-control" required>
                                <option value="">Pilih Metode</option>
                                <option value="tunai">Tunai</option>
                                <option value="scan_barcode">Scan Barcode</option>
                                <option value="potong_gaji">Potong Gaji</option>
                            </select>
                        </div>
                        
                        <div style="border-top: 2px solid #dee2e6; padding-top: 1rem; margin-top: 1rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>Subtotal:</span>
                                <span id="subtotal">Rp 0</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 1.3rem; font-weight: bold; color: #4D58DB;">
                                <span>Total:</span>
                                <span id="total">Rp 0</span>
                            </div>
                        </div>
                        
                        <input type="hidden" name="cart_data" id="cart_data">
                        <button type="submit" name="checkout" class="btn btn-success" 
                                style="width: 100%; margin-top: 1rem; font-size: 1.1rem;" 
                                id="checkout-btn" disabled>
                            💳 Proses Checkout
                        </button>
                    </form>
                    
                    <button onclick="clearCart()" class="btn btn-danger" 
                            style="width: 100%; margin-top: 0.5rem;">
                        🗑️ Kosongkan Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; 2025 <?php echo $setting['nama_koperasi']; ?>. All rights reserved.</p>
        </div>
    </footer>

    <script>
        <?php if (isset($clear_cart) && $clear_cart): ?>
        localStorage.removeItem('cart');
        <?php endif; ?>
        
        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }
        
        function updateCart() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const cartItemsDiv = document.getElementById('cart-items');
            const checkoutBtn = document.getElementById('checkout-btn');
            
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = `
                    <div style="text-align: center; padding: 3rem; color: #666;">
                        <p style="font-size: 3rem;">🛒</p>
                        <p>Keranjang belanja Anda kosong</p>
                        <a href="katalog.php" class="btn btn-primary" style="margin-top: 1rem;">
                            Mulai Belanja
                        </a>
                    </div>
                `;
                checkoutBtn.disabled = true;
                document.getElementById('subtotal').textContent = 'Rp 0';
                document.getElementById('total').textContent = 'Rp 0';
                return;
            }
            
            let html = '';
            let total = 0;
            
            cart.forEach((item, index) => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                
                html += `
                    <div class="cart-item">
                        <div style="background: #f0f0f0; width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; border-radius: 5px; font-size: 2rem;">
                            📦
                        </div>
                        <div>
                            <div style="font-weight: bold; color: #4D58DB;">${item.name}</div>
                            <div style="color: #666; margin-top: 0.3rem;">${formatRupiah(item.price)}</div>
                        </div>
                        <div class="quantity-controls">
                            <button class="quantity-btn" onclick="updateQuantity(${index}, -1)">-</button>
                            <span style="min-width: 30px; text-align: center; font-weight: bold;">${item.quantity}</span>
                            <button class="quantity-btn" onclick="updateQuantity(${index}, 1)">+</button>
                        </div>
                        <div style="font-weight: bold; color: #4D58DB;">
                            ${formatRupiah(subtotal)}
                        </div>
                        <button onclick="removeItem(${index})" class="btn btn-danger" style="padding: 0.5rem;">
                            🗑️
                        </button>
                    </div>
                `;
            });
            
            cartItemsDiv.innerHTML = html;
            document.getElementById('subtotal').textContent = formatRupiah(total);
            document.getElementById('total').textContent = formatRupiah(total);
            document.getElementById('cart_data').value = JSON.stringify(cart);
            checkoutBtn.disabled = false;
            updateCartCount();
        }
        
        function updateQuantity(index, change) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            if (cart[index]) {
                cart[index].quantity += change;
                
                if (cart[index].quantity <= 0) {
                    cart.splice(index, 1);
                } else if (cart[index].quantity > cart[index].stock) {
                    alert('Stok tidak mencukupi!');
                    cart[index].quantity -= change;
                    return;
                }
                
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCart();
            }
        }
        
        function removeItem(index) {
            if (confirm('Hapus barang dari keranjang?')) {
                let cart = JSON.parse(localStorage.getItem('cart')) || [];
                cart.splice(index, 1);
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCart();
            }
        }
        
        function clearCart() {
            if (confirm('Kosongkan semua barang dari keranjang?')) {
                localStorage.removeItem('cart');
                updateCart();
            }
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
        
        // Initialize
        updateCart();
    </script>
</body>
</html>
