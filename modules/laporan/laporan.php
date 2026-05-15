<?php
session_start();
// Menggunakan variabel $koneksi sesuai dengan file koneksi.php Anda
require_once '../../config/koneksi.php'; 

// Cek login (menggunakan session 'login' agar sinkron dengan file Anda)
if (!isset($_SESSION['login'])) {
    header("Location: ../../index.php");
    exit;
}

// Ambil data kategori untuk filter dropdown secara dinamis
$query_kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

include '../../includes/header.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris - INV GUDANG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #0f172a; 
            color: #f1f5f9; 
        }
        
        .main-wrapper { display: flex; min-height: 100vh; }
        .content-container { flex: 1; display: flex; flex-direction: column; min-width: 0; }

        /* HEADER STYLE (Sama dengan Dashboard Gemini) */
        .dashboard-header {
            background: #1e293b;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #334155;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-title h2 { font-size: 1.2rem; font-weight: 700; color: #f8fafc; margin: 0; }
        .header-title p { font-size: 0.8rem; color: #94a3b8; margin: 0; }

        .user-profile { display: flex; align-items: center; gap: 15px; }
        .user-info { text-align: right; }
        .user-info .name { display: block; color: #f8fafc; font-size: 0.9rem; font-weight: 600; }
        .user-info .role { display: block; color: #38bdf8; font-size: 0.75rem; }
        .user-avatar {
            width: 40px; height: 40px;
            background: #38bdf8;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0f172a;
            font-weight: 800;
            font-size: 1.1rem;
        }

        /* MAIN CONTENT */
        .main-content { padding: 40px; flex: 1; }
        .page-title { margin-bottom: 30px; }
        .page-title h3 { font-size: 1.6rem; font-weight: 800; margin-bottom: 8px; }
        .title-line { height: 4px; width: 50px; background: #38bdf8; border-radius: 2px; }

        /* FILTER CARD */
        .filter-card {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 35px;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .form-group { display: flex; flex-direction: column; gap: 10px; }
        .form-group label {
            font-size: 0.75rem;
            color: #94a3b8;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-control {
            background: #0f172a;
            border: 1px solid #334155;
            color: #fff;
            padding: 12px 15px;
            border-radius: 12px;
            outline: none;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .form-control:focus { border-color: #38bdf8; box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2); }

        /* BUTTONS */
        .btn-group { margin-top: 40px; display: flex; gap: 15px; }
        .btn-print {
            background: #38bdf8;
            color: #0f172a;
            border: none;
            padding: 14px 30px;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }
        .btn-print:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(56, 189, 248, 0.3); }

        .btn-reset {
            background: transparent;
            color: #94a3b8;
            border: 1px solid #334155;
            padding: 14px 30px;
            border-radius: 14px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: 0.3s;
        }
        .btn-reset:hover { background: rgba(255, 255, 255, 0.05); color: #fff; }

        /* Custom Date Icon Color */
        input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1); opacity: 0.6; }
    </style>
</head>
<body>

    <div class="main-wrapper">
        <?php include '../../includes/sidebar.php'; ?>

        <div class="content-container">
            <header class="dashboard-header">
                <div class="header-title">
                    <h2>Laporan Inventaris</h2>
                    <p>Cetak rekapitulasi data barang & transaksi</p>
                </div>
                
                <div class="user-profile">
                    <div class="user-info">
                        <span class="name"><?php echo $_SESSION['nama']; ?></span>
                        <span class="role">Administrator</span>
                    </div>
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                    </div>
                </div>
            </header>

            <main class="main-content">
                <div class="page-title">
                    <h3>Parameter Laporan</h3>
                    <div class="title-line"></div>
                </div>

                <div class="filter-card">
                    <form action="cetak_laporan.php" method="GET" target="_blank">
                        <div class="filter-grid">
                            
                            <div class="form-group">
                                <label>Dari Tanggal</label>
                                <input type="date" name="tgl_awal" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Sampai Tanggal</label>
                                <input type="date" name="tgl_akhir" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Kategori Barang</label>
                                <select name="id_kategori" class="form-control">
                                    <option value="">Semua Kategori</option>
                                    <?php while($kat = mysqli_fetch_assoc($query_kategori)): ?>
                                        <option value="<?= $kat['id_kategori']; ?>"><?= htmlspecialchars($kat['nama_kategori']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Jenis Barang / Transaksi</label>
                                <select name="jenis_barang" class="form-control">
                                    <option value="">Semua Jenis</option>
                                    <option value="Masuk">Barang Masuk (Masuk)</option>
                                    <option value="Keluar">Barang Keluar (Keluar)</option>
                                </select>
                            </div>

                        </div>

                        <div class="btn-group">
                            <button type="submit" class="btn-print">
                                <span>🖨️</span> Cetak Laporan PDF
                            </button>
                            <a href="laporan.php" class="btn-reset">Reset Filter</a>
                        </div>
                    </form>
                </div>
            </main>

            <?php include '../../includes/footer.php'; ?>
        </div>
    </div>

</body>
</html>