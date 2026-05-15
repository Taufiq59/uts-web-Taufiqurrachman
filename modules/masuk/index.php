<?php
session_start();
include '../../config/koneksi.php'; 

// Cek login (sesuaikan dengan session 'login' dari file login Anda)
if (!isset($_SESSION['login'])) {
    header("Location: ../../index.php");
    exit;
}

error_reporting(E_ALL ^ E_NOTICE);

// Ambil data filter dari URL
$filter_keyword = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$filter_tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$filter_tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';
$filter_kategori = isset($_GET['id_kategori']) ? $_GET['id_kategori'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Masuk - INV GUDANG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0f172a; color: #f1f5f9; overflow-x: hidden; }
        .main-wrapper { display: flex; min-height: 100vh; width: 100%; }
        .content-container { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .main-content { padding: 2.5rem; background: #0f172a; flex: 1; }
        
        .glass-card {
            background: rgba(30, 41, 59, 0.4); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            border-radius: 20px; 
            overflow: hidden; 
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            margin-bottom: 2rem;
        }

        /* Filter Section */
        .filter-section {
            display: flex;
            gap: 15px;
            padding: 25px;
            background: rgba(15, 23, 42, 0.3);
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group label { font-size: 0.7rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control {
            background: #1e293b;
            border: 1px solid #334155;
            color: #f1f5f9;
            padding: 10px 12px;
            border-radius: 10px;
            outline: none;
            font-size: 0.85rem;
            min-width: 150px;
        }
        .form-control:focus { border-color: #38bdf8; }

        .btn-filter { background: #38bdf8; color: #0f172a; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 700; transition: 0.3s; }
        .btn-filter:hover { background: #7dd3fc; transform: translateY(-1px); }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: rgba(15, 23, 42, 0.6); color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; padding: 20px; }
        td { padding: 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.03); vertical-align: middle; }
        tr:hover { background: rgba(56, 189, 248, 0.03); transition: 0.3s; }
        
        .badge-qty { background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 6px 12px; border-radius: 8px; font-weight: 800; font-size: 0.8rem; }
        .badge-cat { background: rgba(56, 189, 248, 0.1); color: #38bdf8; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
        .text-supplier { color: #f1f5f9; font-weight: 600; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="main-wrapper">
        <?php include '../../includes/sidebar.php'; ?>

        <div class="content-container">
            <?php include '../../includes/header.php'; ?>

            <main class="main-content">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <div>
                        <h2 style="font-weight: 800; font-size: 1.8rem; letter-spacing: -0.5px;">
                            <span style="color: #38bdf8;">📥</span> Riwayat Barang Masuk
                        </h2>
                        <p style="color: #64748b; margin-top: 5px; font-size: 0.9rem;">Daftar penerimaan stok barang dari supplier.</p>
                    </div>
                    <a href="form.php" style="background: #38bdf8; color: #0f172a; text-decoration: none; padding: 12px 24px; border-radius: 12px; font-weight: 700; transition: 0.3s;">
                        + Entry Barang Masuk
                    </a>
                </div>

                <div class="glass-card">
                    <form method="GET" action="" class="filter-section">
                        <div class="form-group" style="flex: 1.5;">
                            <label>Pencarian</label>
                            <input type="text" name="search" class="form-control" placeholder="Nama barang / Supplier / No. Transaksi..." value="<?= htmlspecialchars($filter_keyword) ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="id_kategori" class="form-control">
                                <option value="">Semua Kategori</option>
                                <?php
                                $cat_query = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                                while($cat = mysqli_fetch_array($cat_query)) {
                                    $selected = ($filter_kategori == $cat['id_kategori']) ? 'selected' : '';
                                    echo "<option value='".$cat['id_kategori']."' $selected>".$cat['nama_kategori']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Dari Tanggal</label>
                            <input type="date" name="tgl_mulai" class="form-control" value="<?= $filter_tgl_mulai ?>">
                        </div>

                        <div class="form-group">
                            <label>Sampai Tanggal</label>
                            <input type="date" name="tgl_selesai" class="form-control" value="<?= $filter_tgl_selesai ?>">
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn-filter">Filter</button>
                            <a href="index.php" style="background: rgba(255,255,255,0.05); color: #94a3b8; text-decoration: none; padding: 10px 15px; border-radius: 10px; font-size: 0.85rem; font-weight: 600;">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="glass-card">
                    <table>
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Supplier</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Membangun kondisi WHERE
                            $conditions = ["t.tipe_transaksi = 'masuk'"];
                            
                            if (!empty($filter_keyword)) {
                                $conditions[] = "(b.nama_barang LIKE '%$filter_keyword%' 
                                                 OR t.supplier LIKE '%$filter_keyword%' 
                                                 OR t.id_transaksi LIKE '%$filter_keyword%')";
                            }
                            if (!empty($filter_kategori)) {
                                $conditions[] = "b.id_kategori = '$filter_kategori'";
                            }
                            if (!empty($filter_tgl_mulai) && !empty($filter_tgl_selesai)) {
                                $conditions[] = "t.tanggal BETWEEN '$filter_tgl_mulai' AND '$filter_tgl_selesai'";
                            }

                            $where_clause = implode(" AND ", $conditions);
                            
                            // Query Join dengan tabel barang dan kategori
                            $sql = "SELECT t.*, b.nama_barang, b.kode_barang, k.nama_kategori 
                                    FROM transaksi t 
                                    JOIN barang b ON t.id_barang = b.id_barang 
                                    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
                                    WHERE $where_clause
                                    ORDER BY t.tanggal DESC, t.id_transaksi DESC";
                            
                            $query = mysqli_query($koneksi, $sql);
                            
                            if (mysqli_num_rows($query) > 0) {
                                while ($data = mysqli_fetch_array($query)) {
                            ?>
                            <tr>
                                <td style="color: #38bdf8; font-family: monospace; font-weight: 600;">
                                    TRX-IN-<?= $data['id_transaksi']; ?>
                                </td>
                                <td style="color: #cbd5e1;">
                                    <?= date('d/m/Y', strtotime($data['tanggal'])); ?>
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: #f1f5f9;"><?= $data['nama_barang']; ?></div>
                                    <span class="badge-cat"><?= $data['nama_kategori'] ?? 'Tanpa Kategori'; ?></span>
                                </td>
                                <td>
                                    <span class="badge-qty">+ <?= $data['jumlah']; ?></span>
                                </td>
                                <td>
                                    <span class="text-supplier"><?= !empty($data['supplier']) ? $data['supplier'] : '-'; ?></span>
                                </td>
                                <td style="color: #94a3b8; font-size: 0.85rem;">
                                    <?= !empty($data['keterangan']) ? $data['keterangan'] : '-'; ?>
                                </td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; padding: 60px; color: #64748b;'>Data tidak ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </main>

            <?php include '../../includes/footer.php'; ?>
        </div>
    </div>

</body>
</html>