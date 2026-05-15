<?php
session_start();
include '../../config/koneksi.php'; 

if (isset($_POST['simpan_multi'])) {
    $tanggal = $_POST['tanggal'];
    $penerima = mysqli_real_escape_string($koneksi, $_POST['penerima']);
    $id_barang_array = $_POST['id_barang'];
    $jumlah_array = $_POST['jumlah'];
    $ket_baris_array = $_POST['keterangan_baris'];
    
    if (!isset($_SESSION['login'])) { exit; }
    $user_id = $_SESSION['user_id']; 

    mysqli_begin_transaction($koneksi);
    try {
        foreach ($id_barang_array as $key => $id_barang) {
            if (empty($id_barang)) continue;

            $jumlah = (int)$jumlah_array[$key];
            $keterangan = mysqli_real_escape_string($koneksi, $ket_baris_array[$key]);

            // Cek Stok Terlebih Dahulu
            $cek = mysqli_query($koneksi, "SELECT stok, nama_barang FROM barang WHERE id_barang = '$id_barang'");
            $data_cek = mysqli_fetch_assoc($cek);
            
            if ($data_cek['stok'] < $jumlah) {
                throw new Exception("Stok " . $data_cek['nama_barang'] . " tidak mencukupi!");
            }

            // A. Insert Transaksi (Gunakan kolom 'penerima')
            $sql = "INSERT INTO transaksi (id_barang, tipe_transaksi, jumlah, tanggal, penerima, keterangan) 
                    VALUES ('$id_barang', 'keluar', '$jumlah', '$tanggal', '$penerima', '$keterangan')";
            mysqli_query($koneksi, $sql);

            // B. Kurangi Stok
            mysqli_query($koneksi, "UPDATE barang SET stok = stok - $jumlah WHERE id_barang = '$id_barang'");

            // C. Log Aktivitas
            $log = "Barang Keluar: " . $data_cek['nama_barang'] . " (-$jumlah) ke $penerima";
            mysqli_query($koneksi, "INSERT INTO aktivitas (user_id, deskripsi) VALUES ('$user_id', '$log')");
        }
        mysqli_commit($koneksi);
        echo "<script>alert('Berhasil disimpan!'); window.location.href='index.php';</script>";
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.history.back();</script>";
    }
}