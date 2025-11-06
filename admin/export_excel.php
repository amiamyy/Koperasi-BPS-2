<?php
require_once '../config/database.php';
require_once 'check_admin.php';

// Filter
$bulan = isset($_GET['bulan']) ? clean_input($_GET['bulan']) : date('m');
$tahun = isset($_GET['tahun']) ? clean_input($_GET['tahun']) : date('Y');

$bulan_names = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];

// Query data
$query_transaksi = "SELECT t.*, 
                    (SELECT GROUP_CONCAT(CONCAT(dt.nama_barang, ' (', dt.jumlah, ')') SEPARATOR ', ')
                     FROM detail_transaksi dt 
                     WHERE dt.id_transaksi = t.id_transaksi) as items
                    FROM transaksi t
                    WHERE MONTH(t.tanggal_transaksi) = '$bulan' 
                    AND YEAR(t.tanggal_transaksi) = '$tahun'
                    ORDER BY t.tanggal_transaksi DESC";
$result_transaksi = mysqli_query($conn, $query_transaksi);

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Koperasi_{$bulan_names[$bulan]}_{$tahun}.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Get pengaturan
$query_setting = "SELECT * FROM pengaturan LIMIT 1";
$result_setting = mysqli_query($conn, $query_setting);
$setting = mysqli_fetch_assoc($result_setting);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Koperasi</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #4D58DB;
            color: white;
            font-weight: bold;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .summary {
            margin: 20px 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2><?php echo $setting['nama_koperasi']; ?></h2>
        <h3>LAPORAN TRANSAKSI</h3>
        <p>Periode: <?php echo $bulan_names[$bulan]; ?> <?php echo $tahun; ?></p>
        <p>Dicetak pada: <?php echo date('d F Y H:i:s'); ?></p>
    </div>
    
    <?php
    // Hitung summary
    $total_semua = 0;
    $total_pending = 0;
    $total_proses = 0;
    $total_selesai = 0;
    $total_dibatalkan = 0;
    $jumlah_transaksi = 0;
    
    $temp_data = [];
    while ($row = mysqli_fetch_assoc($result_transaksi)) {
        $temp_data[] = $row;
        $jumlah_transaksi++;
        if ($row['status'] == 'pending') $total_pending += $row['total_harga'];
        elseif ($row['status'] == 'proses') $total_proses += $row['total_harga'];
        elseif ($row['status'] == 'selesai') $total_selesai += $row['total_harga'];
        elseif ($row['status'] == 'dibatalkan') $total_dibatalkan += $row['total_harga'];
        
        if ($row['status'] != 'dibatalkan') {
            $total_semua += $row['total_harga'];
        }
    }
    ?>
    
    <div class="summary">
        <table>
            <tr>
                <th colspan="2">RINGKASAN</th>
            </tr>
            <tr>
                <td>Total Transaksi</td>
                <td><?php echo $jumlah_transaksi; ?> transaksi</td>
            </tr>
            <tr>
                <td>Total Pendapatan (tanpa dibatalkan)</td>
                <td>Rp <?php echo number_format($total_semua, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Transaksi Pending</td>
                <td>Rp <?php echo number_format($total_pending, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Transaksi Proses</td>
                <td>Rp <?php echo number_format($total_proses, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Transaksi Selesai</td>
                <td>Rp <?php echo number_format($total_selesai, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Transaksi Dibatalkan</td>
                <td>Rp <?php echo number_format($total_dibatalkan, 0, ',', '.'); ?></td>
            </tr>
        </table>
    </div>
    
    <h3>DETAIL TRANSAKSI</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Pembeli</th>
                <th>Items</th>
                <th>Total Harga</th>
                <th>Metode Pembayaran</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($temp_data as $trans): 
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>#<?php echo $trans['id_transaksi']; ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($trans['tanggal_transaksi'])); ?></td>
                <td><?php echo $trans['nama_pembeli']; ?></td>
                <td><?php echo $trans['items']; ?></td>
                <td>Rp <?php echo number_format($trans['total_harga'], 0, ',', '.'); ?></td>
                <td><?php 
                    $metode = [
                        'tunai' => 'Tunai',
                        'scan_barcode' => 'Scan Barcode',
                        'potong_gaji' => 'Potong Gaji'
                    ];
                    echo $metode[$trans['metode_pembayaran']]; 
                ?></td>
                <td><?php echo strtoupper($trans['status']); ?></td>
                <td><?php echo $trans['keterangan']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">TOTAL PENDAPATAN (tanpa dibatalkan)</th>
                <th colspan="4">Rp <?php echo number_format($total_semua, 0, ',', '.'); ?></th>
            </tr>
        </tfoot>
    </table>
    
    <br><br>
    <p style="text-align: right;">
        <strong>Petugas: <?php echo $_SESSION['admin_name']; ?></strong>
    </p>
</body>
</html>
