<?php
session_start();
// Menghubungkan ke database.
include '../../config/koneksi.php'; 

if (isset($_POST['simpan_multi'])) {
    // 1. Ambil data dari form
    $tanggal = $_POST['tanggal'];
    // Supplier diambil dari input 'supplier' di form
    $supplier = mysqli_real_escape_string($koneksi, $_POST['supplier']); 
    
    $id_barang_array = $_POST['id_barang'];
    $jumlah_array = $_POST['jumlah'];
    // Keterangan tiap baris diambil dari input 'keterangan_baris'
    $ket_baris_array = $_POST['keterangan_baris']; 
    
    // 2. Cek Sesi Login
    if (!isset($_SESSION['login'])) {
        echo "<script>alert('Sesi habis, silakan login kembali'); window.location.href='../../index.php';</script>";
        exit;
    }
    
    $user_id = $_SESSION['user_id']; 

    $is_error = false;
    $error_msg = "";

    // 3. Mulai Database Transaction agar data konsisten
    mysqli_begin_transaction($koneksi);

    try {
        foreach ($id_barang_array as $key => $id_barang) {
            // Lewati jika baris barang tidak dipilih
            if (empty($id_barang)) continue;

            $jumlah = (int)$jumlah_array[$key];
            $keterangan = mysqli_real_escape_string($koneksi, $ket_baris_array[$key]);

            // A. Insert ke tabel transaksi 
            // Mengisi kolom 'supplier' dan 'keterangan' secara terpisah
            $sql_transaksi = "INSERT INTO transaksi (id_barang, tipe_transaksi, jumlah, tanggal, supplier, keterangan) 
                              VALUES ('$id_barang', 'masuk', '$jumlah', '$tanggal', '$supplier', '$keterangan')";
            
            if (!mysqli_query($koneksi, $sql_transaksi)) {
                throw new Exception("Gagal simpan transaksi: " . mysqli_error($koneksi));
            }

            // B. Update Stok di tabel barang
            $sql_update_stok = "UPDATE barang SET stok = stok + $jumlah WHERE id_barang = '$id_barang'";
            if (!mysqli_query($koneksi, $sql_update_stok)) {
                throw new Exception("Gagal update stok barang: " . mysqli_error($koneksi));
            }

            // C. Ambil nama barang untuk log aktivitas
            $res_barang = mysqli_query($koneksi, "SELECT nama_barang FROM barang WHERE id_barang = '$id_barang'");
            $data_brg = mysqli_fetch_assoc($res_barang);
            $nama_brg = $data_brg['nama_barang'];
            
            // D. Catat ke tabel aktivitas
            $log_deskripsi = "Menambah stok masuk: $nama_brg (+$jumlah) dari $supplier";
            $sql_log = "INSERT INTO aktivitas (user_id, deskripsi) VALUES ('$user_id', '$log_deskripsi')";
            if (!mysqli_query($koneksi, $sql_log)) {
                throw new Exception("Gagal mencatat log aktivitas");
            }
        }

        // Jika semua loop berhasil, simpan permanen
        mysqli_commit($koneksi);

    } catch (Exception $e) {
        // Jika ada kesalahan, batalkan semua insert dalam transaksi ini
        mysqli_rollback($koneksi);
        $is_error = true;
        $error_msg = $e->getMessage();
    }

    // 4. Output hasil
    if (!$is_error) {
        echo "<script>
                alert('Berhasil! Data barang masuk dari $supplier telah disimpan.');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Terjadi kesalahan sistem: " . addslashes($error_msg) . "');
                window.history.back();
              </script>";
    }
}
?>