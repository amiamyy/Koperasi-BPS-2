<?php
require_once '../config/database.php';

if (isset($_GET['id'])) {
    $id = clean_input($_GET['id']);
    
    // Get transaction
    $query_trans = "SELECT * FROM transaksi WHERE id_transaksi = '$id'";
    $result_trans = mysqli_query($conn, $query_trans);
    $trans = mysqli_fetch_assoc($result_trans);
    
    // Get details
    $query_detail = "SELECT * FROM detail_transaksi WHERE id_transaksi = '$id'";
    $result_detail = mysqli_query($conn, $query_detail);
    
    if ($trans) {
        echo "<div style='margin-bottom: 1rem;'>";
        echo "<strong>Transaksi ID:</strong> #" . $trans['id_transaksi'] . "<br>";
        echo "<strong>Nama Pembeli:</strong> " . $trans['nama_pembeli'] . "<br>";
        echo "<strong>Tanggal:</strong> " . format_tanggal($trans['tanggal_transaksi']) . "<br>";
        echo "<strong>Metode Pembayaran:</strong> ";
        $metode = [
            'tunai' => '💵 Tunai',
            'scan_barcode' => '📱 Scan Barcode',
            'potong_gaji' => '💳 Potong Gaji'
        ];
        echo $metode[$trans['metode_pembayaran']] . "<br>";
        echo "<strong>Status:</strong> <span class='badge badge-" . $trans['status'] . "'>" . strtoupper($trans['status']) . "</span>";
        echo "</div>";
        
        echo "<table class='table'>";
        echo "<thead><tr><th>Barang</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>";
        echo "<tbody>";
        
        while ($detail = mysqli_fetch_assoc($result_detail)) {
            echo "<tr>";
            echo "<td>" . $detail['nama_barang'] . "</td>";
            echo "<td>" . format_rupiah($detail['harga']) . "</td>";
            echo "<td>" . $detail['jumlah'] . "</td>";
            echo "<td>" . format_rupiah($detail['subtotal']) . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "<tfoot>";
        echo "<tr><td colspan='3' style='text-align: right;'><strong>TOTAL:</strong></td>";
        echo "<td><strong>" . format_rupiah($trans['total_harga']) . "</strong></td></tr>";
        echo "</tfoot>";
        echo "</table>";
        
        if ($trans['keterangan']) {
            echo "<div style='margin-top: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 5px;'>";
            echo "<strong>Keterangan:</strong><br>" . nl2br($trans['keterangan']);
            echo "</div>";
        }
    }
}
?>
