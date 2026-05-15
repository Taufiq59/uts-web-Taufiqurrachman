<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
require_once 'config/koneksi.php';

// --- DATA WIDGET ---
$total_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang"))['total'];
$total_stok = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(stok) as total FROM barang"))['total'];

// Hitung Barang dengan Stok Kritis (Misal < 10)
$stok_kritis = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang WHERE stok <= 10"))['total'];

// --- LOGIKA DATA GRAFIK (7 Hari Terakhir) ---
$labels = [];
$data_masuk = [];
$data_keluar = [];

for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('D', strtotime($tgl)); // Nama Hari (Mon, Tue, dst)

    // Ambil Qty Masuk per hari
    $m = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM transaksi WHERE tipe_transaksi='masuk' AND DATE(tanggal) = '$tgl'"))['total'];
    $data_masuk[] = $m ? $m : 0;

    // Ambil Qty Keluar per hari
    $k = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM transaksi WHERE tipe_transaksi='keluar' AND DATE(tanggal) = '$tgl'"))['total'];
    $data_keluar[] = $k ? $k : 0;
}

// Riwayat Aktivitas
$query_aktivitas = "SELECT a.*, u.nama_lengkap FROM aktivitas a JOIN users u ON a.user_id = u.id ORDER BY a.waktu DESC LIMIT 5";
$sql_aktivitas = mysqli_query($koneksi, $query_aktivitas);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Modern Dashboard - INV GUDANG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --bg-dark: #070b14;
            --card-bg: rgba(30, 41, 59, 0.5);
            --accent-blue: #38bdf8;
            --accent-rose: #f43f5e;
            --accent-amber: #fbbf24;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--bg-dark); 
            color: #f1f5f9;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Background Animasi */
        .bg-glow {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 50% 50%, #1e293b 0%, #070b14 100%);
            z-index: -1;
        }
        .bg-glow::after {
            content: '';
            position: absolute;
            top: -10%; left: -10%; width: 40%; height: 40%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.1), transparent 70%);
            filter: blur(80px);
            animation: move 20s infinite alternate;
        }

        @keyframes move { from { transform: translate(0,0); } to { transform: translate(100%, 100%); } }

        .main-wrapper { display: flex; }
        .main-content { flex: 1; padding: 2rem; }

        /* Glassmorphism Cards */
        .glass {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 1.5rem;
            transition: 0.3s;
        }
        .glass:hover { border-color: rgba(56, 189, 248, 0.3); }

        /* Statistics Grid */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card { position: relative; overflow: hidden; }
        .stat-card i { position: absolute; right: -10px; bottom: -10px; font-size: 5rem; opacity: 0.05; }
        .stat-card h4 { color: #94a3b8; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card h2 { font-size: 2.2rem; font-weight: 800; margin: 0.5rem 0; }

        .dashboard-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
        }

        /* Activity List */
        .activity-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .activity-icon {
            width: 40px; height: 40px; border-radius: 12px;
            background: rgba(56, 189, 248, 0.1);
            display: flex; align-items: center; justify-content: center; color: var(--accent-blue);
        }

        .btn-refresh {
            background: rgba(56, 189, 248, 0.1);
            color: var(--accent-blue);
            border: none; padding: 8px 16px; border-radius: 10px;
            cursor: pointer; font-weight: 600;
        }

        @media (max-width: 1024px) { .dashboard-layout { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <div class="bg-glow"></div>

    <div class="main-wrapper">
        <?php include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <?php include 'includes/header.php'; ?>

            <header style="margin-bottom: 2.5rem; display: flex; justify-content: space-between; align-items: flex-end;">
                <div>
                    <h1 style="font-weight: 800; font-size: 2rem; letter-spacing: -1px;">Halo, <?= $_SESSION['nama']; ?> 👋</h1>
                    <p style="color: #64748b;">Berikut adalah ringkasan gudang hari ini.</p>
                </div>
                <button class="btn-refresh" onclick="location.reload()">Muat Ulang Data</button>
            </header>

            <div class="stat-grid">
                <div class="glass stat-card">
                    <i data-lucide="package"></i>
                    <h4>Total Produk</h4>
                    <h2><?= number_format($total_barang); ?></h2>
                    <span style="color: var(--accent-blue); font-size: 0.8rem; font-weight: 600;">Jenis Barang Terdaftar</span>
                </div>
                <div class="glass stat-card">
                    <i data-lucide="database"></i>
                    <h4>Stok Keseluruhan</h4>
                    <h2><?= number_format($total_stok); ?></h2>
                    <span style="color: #10b981; font-size: 0.8rem; font-weight: 600;">Unit Tersedia</span>
                </div>
                <div class="glass stat-card">
                    <i data-lucide="alert-triangle"></i>
                    <h4>Stok Kritis</h4>
                    <h2 style="color: var(--accent-rose);"><?= $stok_kritis; ?></h2>
                    <span style="color: var(--accent-rose); font-size: 0.8rem; font-weight: 600;">Perlu Re-stock Segera</span>
                </div>
                <div class="glass stat-card">
                    <i data-lucide="activity"></i>
                    <h4>Trend Keluar</h4>
                    <h2 style="color: var(--accent-amber);"><?= end($data_keluar); ?></h2>
                    <span style="color: #94a3b8; font-size: 0.8rem;">Unit Keluar Hari Ini</span>
                </div>
            </div>

            <div class="dashboard-layout">
                <div class="glass">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <h3 style="font-weight: 700;">Analisis Arus Barang (7 Hari Terakhir)</h3>
                    </div>
                    <canvas id="inventoryChart" style="width: 100%; max-height: 350px;"></canvas>
                </div>

                <div class="glass">
                    <h3 style="font-weight: 700; margin-bottom: 1.5rem;">Aktivitas Terakhir</h3>
                    <div class="activity-feed">
                        <?php while($act = mysqli_fetch_assoc($sql_aktivitas)) : ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i data-lucide="user" style="width: 18px;"></i>
                            </div>
                            <div>
                                <p style="font-size: 0.9rem; font-weight: 600;"><?= $act['nama_lengkap']; ?></p>
                                <p style="font-size: 0.85rem; color: #94a3b8;"><?= $act['deskripsi']; ?></p>
                                <p style="font-size: 0.7rem; color: #64748b; margin-top: 4px;"><?= date('H:i', strtotime($act['waktu'])); ?> • <?= date('d M', strtotime($act['waktu'])); ?></p>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>

            <?php include 'includes/footer.php'; ?>
        </div>
    </div>

    <script>
        // Inisialisasi Icon
        lucide.createIcons();

        // Grafik Terintegrasi Data PHP
        const ctx = document.getElementById('inventoryChart').getContext('2d');
        
        // Gradient Colors
        const blueGrad = ctx.createLinearGradient(0, 0, 0, 400);
        blueGrad.addColorStop(0, 'rgba(56, 189, 248, 0.4)');
        blueGrad.addColorStop(1, 'rgba(56, 189, 248, 0)');

        const roseGrad = ctx.createLinearGradient(0, 0, 0, 400);
        roseGrad.addColorStop(0, 'rgba(244, 63, 94, 0.4)');
        roseGrad.addColorStop(1, 'rgba(244, 63, 94, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($labels); ?>,
                datasets: [{
                    label: 'Masuk',
                    data: <?= json_encode($data_masuk); ?>,
                    borderColor: '#38bdf8',
                    backgroundColor: blueGrad,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 4,
                    pointRadius: 5,
                    pointBackgroundColor: '#38bdf8'
                }, {
                    label: 'Keluar',
                    data: <?= json_encode($data_keluar); ?>,
                    borderColor: '#f43f5e',
                    backgroundColor: roseGrad,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 4,
                    pointRadius: 5,
                    pointBackgroundColor: '#f43f5e'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans', weight: '600' } } }
                },
                scales: {
                    y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#64748b' } },
                    x: { grid: { display: false }, ticks: { color: '#64748b' } }
                }
            }
        });
    </script>
</body>
</html>