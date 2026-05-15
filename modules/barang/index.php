<?php
session_start();
if (!isset($_SESSION['login'])) { 
    header("Location: ../../index.php"); 
    exit; 
}
require_once '../../config/koneksi.php';

// Logika Hapus Barang
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang = '$id'");
    header("Location: index.php");
    exit;
}

// Menangkap filter
$filter_keyword = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$filter_kategori = isset($_GET['id_kategori']) ? mysqli_real_escape_string($koneksi, $_GET['id_kategori']) : '';

// Membangun Query dengan Filter
$conditions = ["1=1"];
if (!empty($filter_keyword)) {
    $conditions[] = "(barang.nama_barang LIKE '%$filter_keyword%' OR barang.kode_barang LIKE '%$filter_keyword%')";
}
if (!empty($filter_kategori)) {
    $conditions[] = "barang.id_kategori = '$filter_kategori'";
}

$where_clause = implode(" AND ", $conditions);

$query = "SELECT barang.*, kategori.nama_kategori 
          FROM barang 
          LEFT JOIN kategori ON barang.id_kategori = kategori.id_kategori 
          WHERE $where_clause
          ORDER BY barang.id_barang DESC";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Barang - INV GUDANG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0f172a; color: #f1f5f9; }
        .main-wrapper { display: flex; min-height: 100vh; }
        .content-container { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .main-content { padding: 2.5rem; flex: 1; }

        /* Glass Card Style */
        .glass-card { 
            background: rgba(30, 41, 59, 0.4); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            border-radius: 20px; 
            overflow: hidden; 
            backdrop-filter: blur(20px); 
            margin-bottom: 2rem; 
        }

        /* Filter Section */
        .filter-section {
            display: flex;
            gap: 15px;
            padding: 20px;
            background: rgba(15, 23, 42, 0.3);
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group label { font-size: 0.7rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; }
        .form-control {
            background: #1e293b;
            border: 1px solid #334155;
            color: #f1f5f9;
            padding: 10px 12px;
            border-radius: 10px;
            outline: none;
            font-size: 0.85rem;
        }

        /* Buttons */
        .btn-add { background: #38bdf8; color: #0f172a; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 700; transition: 0.3s; }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(56, 189, 248, 0.2); }
        .btn-filter { background: #334155; color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 600; }
        .btn-filter:hover { background: #475569; }

        /* Table Style */
        table { width: 100%; border-collapse: collapse; }
        th { background: rgba(15, 23, 42, 0.6); color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; padding: 20px; text-align: left; }
        td { padding: 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.03); color: #cbd5e1; font-size: 0.9rem; }
        tr:hover { background: rgba(56, 189, 248, 0.02); }

        .badge-kategori { background: rgba(56, 189, 248, 0.1); color: #38bdf8; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
        .stok-aman { color: #10b981; font-weight: 800; }
        .stok-kritis { color: #f43f5e; font-weight: 800; }
        
        .btn-edit { color: #fbbf24; text-decoration: none; font-weight: 600; margin-right: 15px; }
        .btn-delete { color: #f43f5e; text-decoration: none; font-weight: 600; }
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
                        <h2 style="font-weight: 800; font-size: 1.8rem;">📦 Manajemen Barang</h2>
                        <p style="color: #64748b;">Kelola data master sparepart dan kontrol stok minimum.</p>
                    </div>
                    <a href="tambah.php" class="btn-add">+ Tambah Barang</a>
                </div>

                <div class="glass-card">
                    <form method="GET" action="" class="filter-section">
                        <div class="form-group" style="flex: 1;">
                            <label>Cari Barang</label>
                            <input type="text" name="search" class="form-control" placeholder="Nama atau kode barang..." value="<?= htmlspecialchars($filter_keyword) ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="id_kategori" class="form-control">
                                <option value="">Semua Kategori</option>
                                <?php
                                $cat_res = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                                while($cat = mysqli_fetch_assoc($cat_res)) {
                                    $sel = ($filter_kategori == $cat['id_kategori']) ? 'selected' : '';
                                    echo "<option value='{$cat['id_kategori']}' $sel>{$cat['nama_kategori']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn-filter">Cari</button>
                            <a href="index.php" style="color: #64748b; text-decoration: none; font-size: 0.8rem; align-self: center;">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="glass-card">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Satuan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0) : ?>
                                <?php while($row = mysqli_fetch_assoc($result)) : ?>
                                <tr>
                                    <td style="font-family: monospace; color: #38bdf8;"><?= $row['kode_barang']; ?></td>
                                    <td style="font-weight: 700; color: #f1f5f9;"><?= $row['nama_barang']; ?></td>
                                    <td><span class="badge-kategori"><?= $row['nama_kategori'] ?? 'N/A'; ?></span></td>
                                    <td class="<?= $row['stok'] <= 5 ? 'stok-kritis' : 'stok-aman'; ?>">
                                        <?= $row['stok']; ?>
                                    </td>
                                    <td><?= $row['satuan']; ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id_barang']; ?>" class="btn-edit">Edit</a>
                                        <a href="index.php?hapus=<?= $row['id_barang']; ?>" class="btn-delete" onclick="return confirm('Hapus barang ini? Data transaksi terkait juga mungkin akan hilang.')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px; color: #64748b;">
                                        Barang tidak ditemukan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>

            <?php include '../../includes/footer.php'; ?>
        </div>
    </div>
</body>
</html>