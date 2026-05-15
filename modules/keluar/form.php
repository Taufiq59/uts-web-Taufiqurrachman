<?php
session_start();
include '../../config/koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: ../../index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Multi Barang Keluar - INV GUDANG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        /* Style sama dengan form masuk namun aksen warna dirubah ke merah/rose */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0f172a; color: #f1f5f9; }
        .main-wrapper { display: flex; min-height: 100vh; width: 100%; }
        .content-container { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .main-content { padding: 2.5rem; flex: 1; }
        .glass-card { background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 24px; padding: 2.5rem; }
        .form-row { display: grid; grid-template-columns: 2.5fr 1fr 1.5fr auto; gap: 15px; margin-bottom: 15px; background: rgba(15, 23, 42, 0.3); padding: 15px; border-radius: 16px; align-items: end; }
        label { display: block; color: #94a3b8; font-size: 0.75rem; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; }
        input, select { width: 100%; background: #0f172a; border: 1px solid #334155; color: #f1f5f9; padding: 12px; border-radius: 12px; outline: none; }
        input:focus { border-color: #f43f5e; }
        .btn-add { background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 2px dashed rgba(244, 63, 94, 0.4); padding: 15px; width: 100%; border-radius: 16px; font-weight: 700; cursor: pointer; margin-bottom: 2rem; }
        .btn-submit { background: #f43f5e; color: white; border: none; padding: 15px 40px; border-radius: 12px; font-weight: 800; cursor: pointer; }
    </style>
</head>
<body>
<div class="main-wrapper">
    <?php include '../../includes/sidebar.php'; ?>
    <div class="content-container">
        <?php include '../../includes/header.php'; ?>
        <main class="main-content">
            <div style="margin-bottom: 2rem;">
                <a href="index.php" style="color: #64748b; text-decoration: none;">← Kembali</a>
                <h2 style="font-weight: 800; font-size: 2rem; margin-top: 10px;">Entry Multi-Barang Keluar</h2>
            </div>
            <div class="glass-card">
                <form action="proses.php" method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 30px; margin-bottom: 2rem;">
                        <div>
                            <label>Tanggal Keluar</label>
                            <input type="date" name="tanggal" required value="<?= date('Y-m-d'); ?>">
                        </div>
                        <div>
                            <label>Nama Penerima / Tujuan</label>
                            <input type="text" name="penerima" required placeholder="Contoh: Toko Cabang A / Divisi Produksi">
                        </div>
                    </div>
                    <div id="input-container">
                        <div class="form-row">
                            <div>
                                <label>Barang</label>
                                <select name="id_barang[]" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php
                                    $barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
                                    while($b = mysqli_fetch_array($barang)) {
                                        echo "<option value='".$b['id_barang']."'>".$b['nama_barang']." (Stok: ".$b['stok'].")</option>";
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
                                <input type="text" name="keterangan_baris[]" placeholder="Catatan tambahan">
                            </div>
                            <div><button type="button" onclick="this.closest('.form-row').remove()" style="background:none; border:none; color:#f43f5e; cursor:pointer;">✕</button></div>
                        </div>
                    </div>
                    <button type="button" class="btn-add" onclick="addRow()">+ Tambah Baris Barang</button>
                    <div style="text-align: right;"><button type="submit" name="simpan_multi" class="btn-submit">Simpan Pengeluaran</button></div>
                </form>
            </div>
        </main>
    </div>
</div>
<script>
    function addRow() {
        const container = document.getElementById('input-container');
        const newRow = container.firstElementChild.cloneNode(true);
        newRow.querySelectorAll('input').forEach(i => i.value = '');
        container.appendChild(newRow);
    }
</script>
</body>
</html>