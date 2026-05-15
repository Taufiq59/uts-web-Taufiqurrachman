<!-- Memanggil SweetAlert2 dari CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<aside class="sidebar" style="width: 260px; background: #0f172a; color: #f1f5f9; min-height: 100vh; border-right: 1px solid #1e293b; display: flex; flex-direction: column;">
    
    <!-- Header Sidebar -->
    <div style="padding: 30px 20px; text-align: center; background: linear-gradient(180deg, rgba(56, 189, 248, 0.05) 0%, transparent 100%); border-bottom: 1px solid #1e293b;">
        <div class="logo-box">
            <span style="font-size: 24px;">📦</span>
        </div>
        <h3 style="color: #f1f5f9; letter-spacing: 1.5px; font-weight: 800; font-size: 1.1rem; margin: 0;">INV-GUDANG</h3>
        <p style="color: #64748b; font-size: 0.7rem; margin-top: 5px; font-weight: 600;">MANAGEMENT SYSTEM</p>
    </div>
    
    <nav style="padding: 20px 15px; flex-grow: 1;">
        <ul style="list-style: none; padding: 0; margin: 0;">
            
            <li class="nav-item">
                <a href="/uts-web-Imam-Taufiqurrachman/dashboard.php" class="nav-link">
                    <span class="icon">📊</span>
                    <span class="text">Dashboard Overview</span>
                </a>
            </li>

            <li class="nav-label">MASTER DATA</li>
            <li class="nav-item">
                <a href="/uts-web-Imam-Taufiqurrachman/modules/barang/index.php" class="nav-link">
                    <span class="icon">📦</span>
                    <span class="text">Inventaris Barang</span>
                </a>
            </li>

            <li class="nav-label">TRANSAKSI</li>
            <li class="nav-item">
                <a href="/uts-web-Imam-Taufiqurrachman/modules/masuk/index.php" class="nav-link">
                    <span class="icon">📥</span>
                    <span class="text">Stok Masuk</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="/uts-web-Imam-Taufiqurrachman/modules/keluar/index.php" class="nav-link">
                    <span class="icon">📤</span>
                    <span class="text">Stok Keluar</span>
                </a>
            </li>

            <li class="nav-label">REKAPITULASI</li>
            <!-- Menu Laporan tetap ada di sini -->
            <li class="nav-item">
                <a href="/uts-web-Imam-Taufiqurrachman/modules/laporan/laporan.php" class="nav-link report-link">
                    <span class="icon">📜</span>
                    <span class="text">Laporan Tahunan</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Bagian Logout di Paling Bawah agar tidak hilang -->
    <div style="padding: 15px; border-top: 1px solid #1e293b; background: rgba(15, 23, 42, 0.5);">
        <a href="javascript:void(0)" onclick="confirmLogout()" class="nav-link logout-btn" style="margin-bottom: 0;">
            <span class="icon">🚪</span>
            <span class="text">Keluar Sistem</span>
        </a>
        <div style="text-align: center; margin-top: 15px;">
            <p style="color: #475569; font-size: 0.65rem; margin: 0;">v2.0.4 Stable Edition</p>
        </div>
    </div>
</aside>

<style>
    /* Properti Utama agar konten tidak tertutup */
    .admin-wrapper { display: flex; min-height: 100vh; }
    .main-content { flex-grow: 1; }

    .nav-label { font-size: 0.65rem; font-weight: 700; color: #475569; padding: 15px 15px 5px; letter-spacing: 1px; }

    .logo-box { 
        width: 50px; height: 50px; background: #38bdf8; border-radius: 12px; 
        margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; 
        box-shadow: 0 0 20px rgba(56, 189, 248, 0.3);
    }

    .nav-link {
        color: #94a3b8; text-decoration: none; display: flex; align-items: center; 
        padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; 
        transition: all 0.3s ease;
    }

    .nav-link:hover { background: rgba(255, 255, 255, 0.05); color: #fff; transform: translateX(5px); }
    .nav-link .icon { margin-right: 12px; font-size: 1.2rem; }
    .nav-link .text { font-size: 0.9rem; font-weight: 500; }

    .report-link:hover { background: rgba(168, 85, 247, 0.1); color: #a855f7; }
    .logout-btn { background: rgba(251, 113, 133, 0.05); color: #fb7185; font-weight: bold; }
    .logout-btn:hover { background: rgba(251, 113, 133, 0.15) !important; color: #ff4d6d !important; }
</style>

<script>
function confirmLogout() {
    Swal.fire({
        title: 'Konfirmasi Keluar',
        text: "Pastikan data pekerjaan Anda sudah tersimpan.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#38bdf8',
        cancelButtonColor: '#475569',
        confirmButtonText: 'Ya, Keluar',
        cancelButtonText: 'Batal',
        background: '#0f172a',
        color: '#f1f5f9',
        backdrop: `rgba(15, 23, 42, 0.9)`
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "/uts-web-Imam-Taufiqurrachman/logout.php";
        }
    });
}
</script>