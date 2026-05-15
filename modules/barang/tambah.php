<?php
session_start();
// Proteksi halaman: Pastikan user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../../index.php");
    exit;
}

require_once '../../config/koneksi.php';

if (isset($_POST['submit'])) {
    $kode = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    $id_kategori = $_POST['id_kategori'];

    // Logika Jika User memilih untuk menambah kategori baru
    if ($id_kategori == "baru") {
        $kategori_baru = mysqli_real_escape_string($koneksi, $_POST['kategori_baru']);
        
        // Cek apakah kategori sudah ada agar tidak duplikat
        $cek_kat = mysqli_query($koneksi, "SELECT id_kategori FROM kategori WHERE nama_kategori = '$kategori_baru'");
        if (mysqli_num_rows($cek_kat) > 0) {
            $row_kat = mysqli_fetch_assoc($cek_kat);
            $id_kategori = $row_kat['id_kategori'];
        } else {
            // Insert kategori baru ke database
            mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$kategori_baru')");
            $id_kategori = mysqli_insert_id($koneksi);
        }
    }

    // Insert data barang ke database
    $query = "INSERT INTO barang (kode_barang, nama_barang, id_kategori, satuan, stok) 
              VALUES ('$kode', '$nama', '$id_kategori', '$satuan', 0)";
    
    if (mysqli_query($koneksi, $query)) {
        // Catat aktivitas ke log untuk dashboard
        $user_id = $_SESSION['user_id'];
        $desc = "Menambah barang baru: $nama ($kode)";
        mysqli_query($koneksi, "INSERT INTO aktivitas (user_id, deskripsi) VALUES ('$user_id', '$desc')");

        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambah barang: " . mysqli_error($koneksi);
    }
}

// Ambil data kategori untuk dropdown[cite: 1]
$kategori_opt = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Inventaris</title>
    
    <!-- Google Fonts & CSS[cite: 1] -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">

    <style>
        body { background-color: #0f172a; color: #f1f5f9; }
        .main-content { background-color: #0f172a !important; }
        
        .form-card { 
            background: #1e293b; 
            padding: 40px; 
            border-radius: 16px; 
            max-width: 600px; 
            margin: 20px auto; 
            border: 1px solid #334155;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #94a3b8; font-size: 0.9rem; }

        input, select { 
            width: 100%; 
            padding: 12px 15px; 
            margin: 5px 0; 
            background: #0f172a; 
            border: 1px solid #334155; 
            color: #f1f5f9; 
            border-radius: 8px; 
            font-size: 1rem;
            transition: all 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #38bdf8;
            box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2);
        }

        .btn-submit { 
            background: #38bdf8; 
            color: #0f172a; 
            font-weight: bold; 
            margin-top: 20px; 
            border: none;
            cursor: pointer;
        }
        
        .btn-submit:hover { background: #0ea5e9; }

        #box_kategori_baru {
            display: none; /* Sembunyikan input kategori baru secara default */
            background: #334155;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Memanggil Sidebar[cite: 1] -->
        <?php include '../../includes/sidebar.php'; ?>
        
        <div class="main-content">
            <!-- Memanggil Header[cite: 1] -->
            <?php include '../../includes/header.php'; ?>
            
            <main style="padding: 30px;">
                <div class="form-card">
                    <h2 style="margin-bottom: 5px; color: #38bdf8;">Tambah Barang Baru</h2>
                    <p style="color: #94a3b8; margin-bottom: 25px;">Masukkan detail inventaris barang ke sistem.</p>

                    <?php if(isset($error)) : ?>
                        <div class="alert-error" style="margin-bottom: 20px;"><?= $error; ?></div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <div class="form-group">
                            <label>Kode Barang</label>
                            <input type="text" name="kode_barang" placeholder="Contoh: BRG-001" required autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label>Nama Barang</label>
                            <input type="text" name="nama_barang" placeholder="Nama lengkap barang" required>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="id_kategori" id="id_kategori" onchange="toggleKategoriBaru()" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php while($k = mysqli_fetch_assoc($kategori_opt)) : ?>
                                    <option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option>
                                <?php endwhile; ?>
                                <option value="baru" style="background: #38bdf8; color: #0f172a; font-weight: bold;">+ Tambah Kategori Baru</option>
                            </select>

                            <!-- Input tambahan jika kategori tidak ada -->
                            <div id="box_kategori_baru">
                                <label style="color: #38bdf8;">Nama Kategori Baru</label>
                                <input type="text" name="kategori_baru" id="input_kategori_baru" placeholder="Masukkan nama kategori baru">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Satuan</label>
                            <input type="text" name="satuan" placeholder="Contoh: Pcs, Box, Kg" required>
                        </div>

                        <button type="submit" name="submit" class="btn-submit">Simpan Barang</button>
                        <a href="index.php" style="display: block; text-align: center; margin-top: 15px; color: #94a3b8; text-decoration: none; font-size: 0.9rem;">Batal</a>
                    </form>
                </div>
            </main>
            <!-- Memanggil Footer[cite: 1] -->
            <?php include '../../includes/footer.php'; ?>
        </div>
    </div>

    <script>
        // Fungsi JS untuk menampilkan input kategori baru jika opsi "baru" dipilih
        function toggleKategoriBaru() {
            var select = document.getElementById("id_kategori");
            var box = document.getElementById("box_kategori_baru");
            var input = document.getElementById("input_kategori_baru");

            if (select.value === "baru") {
                box.style.display = "block";
                input.required = true;
                input.focus();
            } else {
                box.style.display = "none";
                input.required = false;
            }
        }
    </script>
    <script src="../../assets/js/script.js"></script>
</body>
</html>