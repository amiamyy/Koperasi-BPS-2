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
    
    // Get setting
    $query_setting = "SELECT * FROM pengaturan LIMIT 1";
    $result_setting = mysqli_query($conn, $query_setting);
    $setting = mysqli_fetch_assoc($result_setting);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi #<?php echo $trans['id_transaksi']; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: white;
        }
        
        .nota {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #4D58DB;
            padding: 30px;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #4D58DB;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            color: #4D58DB;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .header p {
            margin: 3px 0;
            font-size: 14px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .info-item {
            font-size: 14px;
        }
        
        .info-item strong {
            color: #4D58DB;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        
        table th {
            background: #4D58DB;
            color: white;
            font-weight: bold;
        }
        
        table tfoot td {
            font-weight: bold;
            font-size: 16px;
            background: #f8f9fa;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #4D58DB;
            text-align: center;
            font-size: 12px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .status-pending { background: #F4F754; color: #2c3e50; }
        .status-proses { background: #C4A3C6; color: white; }
        .status-selesai { background: #28a745; color: white; }
        .status-dibatalkan { background: #dc3545; color: white; }
        
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 30px;
            background: #4D58DB;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        
        .print-btn:hover {
            background: #3d48bb;
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="print-btn no-print">🖨️ Cetak Nota</button>
    
    <div class="nota">
        <div class="header">
            <h1><?php echo $setting['nama_koperasi']; ?></h1>
            <p><?php echo $setting['alamat']; ?></p>
            <p>Telp: <?php echo $setting['no_telp']; ?> | Email: <?php echo $setting['email']; ?></p>
        </div>
        
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="color: #4D58DB;">NOTA TRANSAKSI</h2>
        </div>
        
        <div class="info-grid">
            <div class="info-item">
                <strong>No. Transaksi:</strong><br>
                #<?php echo $trans['id_transaksi']; ?>
            </div>
            <div class="info-item">
                <strong>Tanggal:</strong><br>
                <?php echo format_tanggal($trans['tanggal_transaksi']); ?>
            </div>
            <div class="info-item">
                <strong>Nama Pembeli:</strong><br>
                <?php echo $trans['nama_pembeli']; ?>
            </div>
            <div class="info-item">
                <strong>Metode Pembayaran:</strong><br>
                <?php
                $metode = [
                    'tunai' => 'Tunai',
                    'scan_barcode' => 'Scan Barcode',
                    'potong_gaji' => 'Potong Gaji'
                ];
                echo $metode[$trans['metode_pembayaran']];
                ?>
            </div>
        </div>
        
        <div style="margin-bottom: 15px;">
            <strong>Status:</strong> 
            <span class="status-badge status-<?php echo $trans['status']; ?>">
                <?php echo strtoupper($trans['status']); ?>
            </span>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while ($detail = mysqli_fetch_assoc($result_detail)): 
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $detail['nama_barang']; ?></td>
                    <td><?php echo format_rupiah($detail['harga']); ?></td>
                    <td><?php echo $detail['jumlah']; ?></td>
                    <td><?php echo format_rupiah($detail['subtotal']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align: right;">TOTAL PEMBAYARAN:</td>
                    <td><?php echo format_rupiah($trans['total_harga']); ?></td>
                </tr>
            </tfoot>
        </table>
        
        <?php if ($trans['keterangan']): ?>
        <div style="margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px;">
            <strong>Keterangan:</strong><br>
            <?php echo nl2br($trans['keterangan']); ?>
        </div>
        <?php endif; ?>
        
        <div class="footer">
            <p><strong>Terima kasih atas kepercayaan Anda!</strong></p>
            <p>Nota ini dicetak pada <?php echo date('d/m/Y H:i:s'); ?></p>
            <p style="margin-top: 10px; font-style: italic;">
                Mohon tunjukkan nota ini saat pengambilan barang
            </p>
        </div>
    </div>
</body>
</html>
