<?php
session_start();
require_once '../../config/koneksi.php'; 

if (!isset($_SESSION['login'])) {
    die("Silakan login terlebih dahulu.");
}

// Menangkap filter tanggal
$tgl_awal     = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir    = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

// 1. Ambil daftar barang yang memiliki transaksi dalam rentang waktu tersebut
$sql_barang = "SELECT DISTINCT b.id_barang, b.nama_barang, b.kode_barang, b.stok 
               FROM barang b 
               JOIN transaksi t ON b.id_barang = t.id_barang 
               WHERE 1=1";

if (!empty($tgl_awal) && !empty($tgl_akhir)) { 
    $sql_barang .= " AND t.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'"; 
}
$query_barang = mysqli_query($koneksi, $sql_barang);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Stok Barang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .tabel-container { margin-bottom: 50px; page-break-inside: avoid; }
        
        /* Header Merah sesuai Gambar Referensi */
        .card-header {
            width: 100%;
            background-color: #ff0000;
            color: white;
            text-align: center;
            padding: 10px 0;
            font-weight: bold;
            font-size: 18px;
            border: 2px solid black;
            text-transform: uppercase;
        }

        .stok-aktual-box {
            display: flex;
            border-left: 2px solid black;
            border-right: 2px solid black;
            border-bottom: 2px solid black;
        }

        .stok-label {
            flex: 2;
            padding: 10px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            border-right: 2px solid black;
        }

        .stok-value {
            flex: 1;
            padding: 10px;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
        }

        table { width: 100%; border-collapse: collapse; }
        th { background-color: #ff0000; color: white; border: 2px solid black; padding: 12px; }
        td { border: 1px solid black; padding: 8px; text-align: center; font-weight: bold; }

        .col-keterangan { background-color: #ffff00; text-align: left; padding-left: 15px; } 
        .col-stok { background-color: #00b0f0; color: black; } 
        
        .row-empty td { height: 25px; }

        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <?php 
    // Looping setiap barang (Membuat tabel baru ke bawah jika ada barang berbeda)
    while($barang = mysqli_fetch_array($query_barang)) { 
        $id_b = $barang['id_barang'];
    ?>
    <div class="tabel-container">
        <div class="card-header">
            <?php echo strtoupper($barang['nama_barang'] . " (" . $barang['kode_barang'] . ")"); ?>
        </div>

        <div class="stok-aktual-box">
            <div class="stok-label">STOK AKTUAL</div>
            <div class="stok-value"><?php echo $barang['stok']; ?></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="15%">Tanggal</th>
                    <th width="40%">Supplier / Penerima</th> <th width="15%">Masuk</th>
                    <th width="15%">Keluar</th>
                    <th width="15%">Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Ambil transaksi khusus untuk barang ini
                $running_stok = 0;
                $sql_t = "SELECT * FROM transaksi WHERE id_barang = '$id_b'";
                if (!empty($tgl_awal) && !empty($tgl_akhir)) { 
                    $sql_t .= " AND tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'"; 
                }
                $sql_t .= " ORDER BY tanggal ASC, id_transaksi ASC";
                $query_t = mysqli_query($koneksi, $sql_t);

                while($t = mysqli_fetch_array($query_t)) {
                    $masuk = ($t['tipe_transaksi'] == 'masuk') ? $t['jumlah'] : 0;
                    $keluar = ($t['tipe_transaksi'] == 'keluar') ? $t['jumlah'] : 0;
                    $running_stok += ($masuk - $keluar);
                    
                    // Logika Keterangan: Supplier untuk masuk, Penerima untuk keluar
                    $info = ($t['tipe_transaksi'] == 'masuk') ? "DARI: ".$t['supplier'] : "KE: ".$t['penerima'];
                ?>
                <tr>
                    <td><?php echo date('d/m/Y', strtotime($t['tanggal'])); ?></td>
                    <td class="col-keterangan"><?php echo strtoupper($info); ?></td>
                    <td><?php echo ($masuk > 0) ? $masuk : ''; ?></td>
                    <td><?php echo ($keluar > 0) ? $keluar : ''; ?></td>
                    <td class="col-stok"><?php echo $running_stok; ?></td>
                </tr>
                <?php } ?>

                <?php for($i=0; $i<5; $i++) { ?>
                <tr class="row-empty">
                    <td></td><td class="col-keterangan"></td><td></td><td></td><td class="col-stok"></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } ?>

</body>
</html>