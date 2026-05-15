<footer style="
    background: rgba(15, 23, 42, 0.9); 
    backdrop-filter: blur(8px); 
    -webkit-backdrop-filter: blur(8px); 
    color: #94a3b8; 
    padding: 20px 30px; 
    border-top: 1px solid rgba(51, 65, 85, 0.5); 
    margin-top: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
">
    <!-- Bagian Kiri: Copyright -->
    <div style="display: flex; align-items: center; gap: 10px;">
        <span style="
            background: rgba(56, 189, 248, 0.1); 
            color: #38bdf8; 
            padding: 5px 10px; 
            border-radius: 8px; 
            font-size: 11px; 
            font-weight: 700;
        ">
            &copy; <?= date('Y'); ?>
        </span>
        <span style="font-size: 13px; letter-spacing: 0.3px;">
            <strong style="color: #f1f5f9;">Inventaris Gudang</strong> 
            <span style="margin: 0 8px; color: #334155;">|</span> 
            Sistem Manajemen Stok Mandiri
        </span>
    </div>

    <!-- Bagian Kanan: Status & Links -->
    <div style="display: flex; align-items: center; gap: 20px;">
        <!-- Indikator Status Sistem -->
        <div style="display: flex; align-items: center; gap: 8px;">
            <div class="pulse-status"></div>
            <span style="font-size: 12px; font-weight: 500; color: #64748b;">System Online</span>
        </div>

        <!-- Tombol Bantuan Mini -->
        <a href="#" class="footer-link">
            <span>Help Center</span>
        </a>
    </div>
</footer>

<style>
    /* Animasi Titik Status (Pulse) */
    .pulse-status {
        width: 8px;
        height: 8px;
        background: #10b981; /* Warna Hijau Emerald */
        border-radius: 50%;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4);
        animation: pulse-green 2s infinite;
    }

    @keyframes pulse-green {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    /* Link Style */
    .footer-link {
        color: #64748b;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        padding: 5px 12px;
        border-radius: 6px;
        border: 1px solid transparent;
    }

    .footer-link:hover {
        color: #38bdf8;
        background: rgba(56, 189, 248, 0.05);
        border-color: rgba(56, 189, 248, 0.2);
    }
</style>