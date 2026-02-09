<?php
session_start();
include '../config/koneksi.php';

// PROSES SIMPAN
// Pastikan nama tombolnya 'simpan_logbook' (sesuai form di logbook.php)
if(isset($_POST['simpan_logbook'])){ 
    $id_pegawai     = $_SESSION['id_pegawai'];
    
    $tanggal        = $_POST['tanggal'];
    $waktu_mulai    = $_POST['waktu_mulai'];
    $waktu_selesai  = $_POST['waktu_selesai']; 
    $aktivitas      = $_POST['aktivitas'];
    $output         = $_POST['output'];

    // Insert data
    $query = "INSERT INTO logbook_harian 
              (id_pegawai, tanggal, waktu_mulai, waktu_selesai, aktivitas, output_hasil) 
              VALUES 
              ('$id_pegawai', '$tanggal', '$waktu_mulai', '$waktu_selesai', '$aktivitas', '$output')";
    
    if(mysqli_query($koneksi, $query)){
        header("location:logbook.php?pesan=Kegiatan Berhasil Disimpan");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// PROSES HAPUS
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM logbook_harian WHERE id_logbook='$id'");
    header("location:logbook.php?pesan=Data Dihapus");
}
?>