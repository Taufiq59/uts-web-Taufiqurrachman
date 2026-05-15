<?php
session_start();
include '../../config/koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Entry Multi-Barang Masuk - INV GUDANG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0f172a; color: #f1f5f9; }
        .main-wrapper { display: flex; min-height: 100vh; width: 100%; }
        .content-container { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .main-content { padding: 2.5rem; background: #0f172a; flex: 1; }
        
        .glass-card {
            background: rgba(30, 41, 59, 0.4); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            border-radius: 24px; 
            padding: 2.5rem;
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .form-row { 
            display: grid; 
            grid-template-columns: 2.5fr 1fr 1.5fr auto; 
            gap: 15px; 
            margin-bottom: 15px; 
            background: rgba(15, 23, 42, 0.3);
            padding: 15px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.02);
            align-items: end;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        label { display: block; color: #94a3b8; font-size: 0.75rem; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; }
        
        input, select {
            width: 100%; background: #0f172a; border: 1px solid #334155; color: #f1f5f9; padding: 12px; border-radius: 12px; outline: none; transition: 0.3s;
        }

        input:focus, select:focus { border-color: #38bdf8; box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.1); }

        .btn-add { background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 2px dashed rgba(56, 189, 248, 0.4); padding: 15px; width: 100%; border-radius: 16px; font-weight: 700; cursor: pointer; margin-bottom: 2rem; transition: 0.3s; }
        .btn-add:hover { background: rgba(56, 189, 248, 0.2); border-color: #38bdf8; }

        .btn-remove { background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: none; padding: 12px; border-radius: 10px; cursor: pointer; transition: 0.3s; }
        .btn-remove:hover { background: #f43f5e; color: white; }

        .btn-submit { background: #38bdf8; color: #0f172a; border: none; padding: 15px 40px; border-radius: 12px; font-weight: 800; cursor: pointer; box-shadow: 0 10px 20px rgba(56, 189, 248, 0.2); }
    </style>
</head>
<body>

<div class="main-wrapper">
    <?php include '../../includes/sidebar.php'; ?>

    <div class="content-container">
        <?php include '../../includes/header.php'; ?>

        <main class="main-content">
            <div style="margin-bottom: 2rem;">
                <a href="index.php" style="color: #64748b; text-decoration: none; font-size: 0.9rem;">← Kembali ke Riwayat</a>
                <h2 style="font-weight: 800; font-size: 2rem; margin-top: 10px;">Entry Multi-Barang Masuk</h2>
            </div>

            <div class="glass-card">
                <form action="proses.php" method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 30px; margin-bottom: 2rem;">
                        <div>
                            <label>Tanggal Transaksi</label>
                            <input type="date" name="tanggal" required value="<?= date('Y-m-d'); ?>">
                        </div>
                        <div>
                            <label>Nama Supplier</label>
                            <input type="text" name="supplier" required placeholder="Contoh: PT. Elektronik Jaya" autocomplete="off">
                        </div>
                    </div>

                    <div id="input-container">
                        <div class="form-row">
                            <div>
                                <label>Barang</label>
                                <select name="id_barang[]" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php
                                    $barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");
                                    while($b = mysqli_fetch_array($barang)) {
                                        echo "<option value='".$b['id_barang']."'>".$b['kode_barang']." - ".$b['nama_barang']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div>
                                <label>Quantity</label>
                                <input type="number" name="jumlah[]" min="1" placeholder="0" required>
                            </div>
                            <div>
                                <label>Keterangan</label>
                                <input type="text" name="keterangan_baris[]" placeholder="Misal: Kondisi OK">
                            </div>
                            <div>
                                <button type="button" class="btn-remove" onclick="removeRow(this)">✕</button>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn-add" onclick="addRow()">+ Tambah Baris Barang Lain</button>

                    <div style="text-align: right; border-top: 1px solid rgba(255, 255, 255, 0.05); padding-top: 2rem;">
                        <button type="reset" style="background: transparent; color: #64748b; border: none; margin-right: 20px; cursor: pointer;">Reset Form</button>
                        <button type="submit" name="simpan_multi" class="btn-submit">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

<script>
    function addRow() {
        const container = document.getElementById('input-container');
        const rows = container.querySelectorAll('.form-row');
        const firstRow = rows[0];
        const newRow = firstRow.cloneNode(true);
        
        // Reset nilai input di baris baru
        newRow.querySelectorAll('input').forEach(input => input.value = '');
        newRow.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
        
        container.appendChild(newRow);
    }

    function removeRow(btn) {
        const container = document.getElementById('input-container');
        if (container.childElementCount > 1) {
            btn.closest('.form-row').remove();
        } else {
            alert('Minimal harus ada satu barang yang dimasukkan.');
        }
    }
</script>

</body>
</html>