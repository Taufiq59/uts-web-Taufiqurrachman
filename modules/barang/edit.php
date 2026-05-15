<?php
session_start();
// Proteksi halaman: Pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../../index.php");
    exit;
}

require_once '../../config/koneksi.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Query untuk mengambil data barang berdasarkan ID untuk ditampilkan di form
$query_barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang = '$id'");
$data = mysqli_fetch_assoc($query_barang);

// Jika data tidak ditemukan
if (mysqli_num_rows($query_barang) < 1) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// Logika ketika tombol Update ditekan
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $id_kategori = $_POST['id_kategori'];
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);

    // Query Update Data
    $sql_update = "UPDATE barang SET 
                    nama_barang = '$nama', 
                    id_kategori = '$id_kategori', 
                    satuan = '$satuan' 
                   WHERE id_barang = '$id'";

    if (mysqli_query($koneksi, $sql_update)) {
        // Catat aktivitas ke log (Opsional untuk widget dashboard)[cite: 1]
        $user_id = $_SESSION['user_id'];
        $desc = "Mengubah data barang: " . $data['kode_barang'];
        mysqli_query($koneksi, "INSERT INTO aktivitas (user_id, deskripsi) VALUES ('$user_id', '$desc')");

        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        $error = "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}

// Ambil data kategori untuk dropdown[cite: 1]
$kategori_options = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - Inventaris Gudang</title>
    
    <!-- Google Fonts & CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">

    <style>
        body { background-color: #0f172a; color: #f1f5f9; }
        .main-content { background-color: #0f172a !important; }
        
        .form-container {
            background: #1e293b;
            padding: 40px;
            border-radius: 16px;
            border: 1px solid #334155;
            max-width: 700px;
            margin: 0 auto;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #94a3b8; font-size: 0.9rem; }
        
        input, select {
            width: 100%;
            padding: 12px 15px;
            background: #0f172a;
            border: 1px solid #334155;
            color: #f1f5f9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #38bdf8;
        }

        input[readonly] { background: #1e293b; color: #64748b; cursor: not-allowed; }

        .btn-group { display: flex; gap: 10px; margin-top: 30px; }
        .btn-save { background: #38bdf8; color: #0f172a; border: none; font-weight: bold; cursor: pointer; flex: 2; }
        .btn-cancel { background: #334155; color: white; text-decoration: none; text-align: center; padding: 12px; border-radius: 8px; flex: 1; font-size: 1rem; }
        .btn-save:hover { background: #0ea5e9; }
    </style>
</head>
<body>

    <div class="admin-wrapper">
        <!-- Memanggil Sidebar[cite: 1] -->
        <?php include '../../includes/sidebar.php'; ?>

        <div class="main-content">
            <!-- Memanggil Header[cite: 1] -->
            <?php include '../../includes/header.php'; ?>

            <main style="padding: 40px;">
                <div class="form-container">
                    <h2 style="margin-bottom: 10px; color: #38bdf8;">Edit Data Barang</h2>
                    <p style="color: #94a3b8; margin-bottom: 30px;">Sesuaikan informasi barang di bawah ini.</p>

                    <?php if(isset($error)) : ?>
                        <div class="alert-error" style="margin-bottom: 20px;"><?= $error; ?></div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <div class="form-group">
                            <label>Kode Barang (Tidak dapat diubah)</label>
                            <input type="text" value="<?= $data['kode_barang']; ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label>Nama Barang</label>
                            <input type="text" name="nama_barang" value="<?= $data['nama_barang']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="id_kategori" required>
                                <?php while($kat = mysqli_fetch_assoc($kategori_options)) : ?>
                                    <option value="<?= $kat['id_kategori']; ?>" <?= ($kat['id_kategori'] == $data['id_kategori']) ? 'selected' : ''; ?>>
                                        <?= $kat['nama_kategori']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Satuan</label>
                            <input type="text" name="satuan" value="<?= $data['satuan']; ?>" required>
                        </div>

                        <div class="btn-group">
                            <a href="index.php" class="btn-cancel">Batal</a>
                            <button type="submit" name="update" class="btn-save">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </main>

            <!-- Memanggil Footer[cite: 1] -->
            <?php include '../../includes/footer.php'; ?>
        </div>
    </div>

    <script src="../../assets/js/script.js"></script>
</body>
</html>