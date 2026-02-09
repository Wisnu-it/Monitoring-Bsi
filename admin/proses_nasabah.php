<?php
include '../config/koneksi.php';

// --- LOGIKA TAMBAH NASABAH ---
if(isset($_POST['simpan_nasabah'])){
    // Ambil Data dari Form
    $nik            = $_POST['nik'];
    $cif            = $_POST['cif'];
    $nama_lengkap   = $_POST['nama_lengkap'];
    $tempat_lahir   = $_POST['tempat_lahir'];
    $tanggal_lahir  = $_POST['tanggal_lahir'];
    $jenis_kelamin  = $_POST['jenis_kelamin'];
    $status_nikah   = $_POST['status_perkawinan'];
    $nama_ibu       = $_POST['nama_ibu_kandung'];
    
    $no_hp          = $_POST['no_hp'];
    $pekerjaan      = $_POST['pekerjaan'];
    $no_rekening    = $_POST['no_rekening'];
    $alamat         = $_POST['alamat'];        // Alamat KTP
    $alamat_aktif   = $_POST['alamat_aktif'];  // Alamat Domisili
    
    // Data Default
    $password       = md5("123456"); // Password default login nasabah
    $created_at     = date('Y-m-d H:i:s');

    // Query INSERT
    $query = "INSERT INTO nasabah (
                nik, cif, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, status_perkawinan, 
                nama_ibu_kandung, no_hp, pekerjaan, no_rekening, alamat, alamat_aktif, password, created_at
              ) VALUES (
                '$nik', '$cif', '$nama_lengkap', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$status_nikah',
                '$nama_ibu', '$no_hp', '$pekerjaan', '$no_rekening', '$alamat', '$alamat_aktif', '$password', '$created_at'
              )";
    
    if(mysqli_query($koneksi, $query)){
        header("Location: data_nasabah.php?pesan=Berhasil Tambah Data");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// --- LOGIKA UPDATE NASABAH ---
if(isset($_POST['update_nasabah'])){
    $id_nasabah     = $_POST['id_nasabah'];
    $nik            = $_POST['nik'];
    $nama_lengkap   = $_POST['nama_lengkap'];
    $tempat_lahir   = $_POST['tempat_lahir'];
    $tanggal_lahir  = $_POST['tanggal_lahir'];
    $jenis_kelamin  = $_POST['jenis_kelamin'];
    $status_nikah   = $_POST['status_perkawinan'];
    $nama_ibu       = $_POST['nama_ibu_kandung'];
    
    $no_hp          = $_POST['no_hp'];
    $pekerjaan      = $_POST['pekerjaan'];
    $no_rekening    = $_POST['no_rekening'];
    $alamat         = $_POST['alamat'];
    $alamat_aktif   = $_POST['alamat_aktif'];

    $query = "UPDATE nasabah SET 
                nik = '$nik',
                nama_lengkap = '$nama_lengkap',
                tempat_lahir = '$tempat_lahir',
                tanggal_lahir = '$tanggal_lahir',
                jenis_kelamin = '$jenis_kelamin',
                status_perkawinan = '$status_nikah',
                nama_ibu_kandung = '$nama_ibu',
                no_hp = '$no_hp',
                pekerjaan = '$pekerjaan',
                no_rekening = '$no_rekening',
                alamat = '$alamat',
                alamat_aktif = '$alamat_aktif'
              WHERE id_nasabah = '$id_nasabah'";
    
    if(mysqli_query($koneksi, $query)){
        header("Location: data_nasabah.php?pesan=Data Berhasil Diupdate");
    } else {
        echo "Gagal Update: " . mysqli_error($koneksi);
    }
}

// --- LOGIKA HAPUS NASABAH ---
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $query = "DELETE FROM nasabah WHERE id_nasabah = '$id'";
    if(mysqli_query($koneksi, $query)){
        header("Location: data_nasabah.php?pesan=Data Berhasil Dihapus");
    } else {
        echo "Gagal Hapus: " . mysqli_error($koneksi);
    }
}
?>