<?php
require_once '../config/database.php';

if (isset($_GET['id'])) {
    $id = clean_input($_GET['id']);
    
    // Get anggota info
    $query_anggota = "SELECT * FROM anggota WHERE id_anggota = '$id'";
    $result_anggota = mysqli_query($conn, $query_anggota);
    $anggota = mysqli_fetch_assoc($result_anggota);
    
    // Get transactions
    $query_trans = "SELECT * FROM transaksi WHERE id_anggota = '$id' ORDER BY tanggal_transaksi DESC";
    $result_trans = mysqli_query($conn, $query_trans);
    
    if ($anggota) {
        echo "<div style='margin-bottom: 1.5rem; padding: 1rem; background: #f8f9fa; border-radius: 5px;'>";
        echo "<strong>Nama:</strong> " . $anggota['nama_lengkap'] . "<br>";
        echo "<strong>NIP:</strong> " . $anggota['nip'] . "<br>";
        echo "<strong>Unit Kerja:</strong> " . $anggota['unit_kerja'];
        echo "</div>";
        
        if (mysqli_num_rows($result_trans) > 0) {
            echo "<table class='table'>";
            echo "<thead><tr><th>ID</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>";
            echo "<tbody>";
            
            $total_pembelian = 0;
            while ($trans = mysqli_fetch_assoc($result_trans)) {
                if ($trans['status'] != 'dibatalkan') {
                    $total_pembelian += $trans['total_harga'];
                }
                
                echo "<tr>";
                echo "<td>#" . $trans['id_transaksi'] . "</td>";
                echo "<td>" . format_tanggal($trans['tanggal_transaksi']) . "</td>";
                echo "<td>" . format_rupiah($trans['total_harga']) . "</td>";
                echo "<td><span class='badge badge-" . $trans['status'] . "'>" . strtoupper($trans['status']) . "</span></td>";
                echo "</tr>";
            }
            
            echo "</tbody>";
            echo "<tfoot><tr><td colspan='2'><strong>TOTAL PEMBELIAN:</strong></td>";
            echo "<td colspan='2'><strong>" . format_rupiah($total_pembelian) . "</strong></td></tr></tfoot>";
            echo "</table>";
        } else {
            echo "<p style='text-align: center; padding: 2rem; color: #666;'>Belum ada transaksi</p>";
        }
    }
}
?>
