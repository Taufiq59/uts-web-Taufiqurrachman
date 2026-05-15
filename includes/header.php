<header style="
    background: rgba(15, 23, 42, 0.8); 
    backdrop-filter: blur(12px); 
    -webkit-backdrop-filter: blur(12px); 
    color: #f1f5f9; 
    padding: 0.8rem 2.5rem; 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    border-bottom: 1px solid rgba(51, 65, 85, 0.5); 
    position: sticky; 
    top: 0; 
    z-index: 999;
">
    <!-- Bagian Kiri: Breadcrumb atau Judul Sesi -->
    <div class="header-left" style="display: flex; align-items: center; gap: 10px;">
        <div style="width: 4px; height: 20px; background: #38bdf8; border-radius: 10px;"></div>
        <span style="
            font-weight: 700; 
            letter-spacing: 0.5px; 
            font-size: 0.9rem;
            color: #94a3b8;
            text-transform: uppercase;
        ">
            Sistem Kendali <span style="color: #38bdf8;">Persediaan</span>
        </span>
    </div>

    <!-- Bagian Kanan: User Profile -->
    <div class="header-right" style="display: flex; align-items: center; gap: 20px;">
        <!-- Notifikasi Badge (Corak Tambahan) -->
        <div style="position: relative; cursor: pointer; color: #64748b;" onmouseover="this.style.color='#38bdf8'" onmouseout="this.style.color='#64748b'">
            <span style="font-size: 1.2rem;">🔔</span>
            <span style="position: absolute; top: -2px; right: -2px; width: 8px; height: 8px; background: #fb7185; border-radius: 50%; border: 2px solid #0f172a;"></span>
        </div>

        <!-- Info Pengguna -->
        <div style="display: flex; align-items: center; gap: 12px; padding-left: 20px; border-left: 1px solid #334155;">
            <div style="text-align: right; line-height: 1;">
                <p style="margin: 0; font-size: 0.85rem; font-weight: 600; color: #f1f5f9;">
                    <?= $_SESSION['nama']; ?>
                </p>
                <small style="font-size: 0.7rem; color: #64748b;">Administrator</small>
            </div>
            
            <!-- Avatar dengan Lingkaran Animasi -->
            <div class="avatar-wrapper">
                <div class="avatar-circle">
                    <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
    /* Animasi pada Avatar */
    .avatar-wrapper {
        position: relative;
        padding: 3px;
        border-radius: 50%;
        background: linear-gradient(45deg, #38bdf8, #818cf8);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease;
    }

    .avatar-wrapper:hover {
        transform: scale(1.1) rotate(5deg);
    }

    .avatar-circle {
        width: 32px; 
        height: 32px; 
        background: #0f172a; 
        border-radius: 50%; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        color: #38bdf8; 
        font-weight: 800;
        font-size: 14px;
        border: 2px solid #0f172a;
    }

    /* Efek Glow pada Header saat Scroll (Sticky) */
    header {
        transition: box-shadow 0.3s ease;
    }
    
    header:hover {
        box-shadow: 0 10px 30px -10px rgba(0,0,0,0.5);
    }
</style>