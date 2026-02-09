<?php
session_start();
include 'config/koneksi.php';

// Tangkap input dari form login
$username = $_POST['username'];
$password = md5($_POST['password']); 

// 1. CEK TABEL PEGAWAI
$login_pegawai = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE username='$username' AND password='$password'");
if(mysqli_num_rows($login_pegawai) > 0){
    $data = mysqli_fetch_assoc($login_pegawai);
    
    $_SESSION['username']     = $username;
    $_SESSION['nama_lengkap'] = $data['nama_lengkap']; // Pastikan ini 'nama_lengkap'
    $_SESSION['id_pegawai']   = $data['id_pegawai'];
    $_SESSION['status']       = "login_pegawai";
    
    header("location:admin/index.php");

} else {
    // 2. CEK TABEL NASABAH
    $login_nasabah = mysqli_query($koneksi, "SELECT * FROM nasabah WHERE cif='$username' AND password='$password'");
    if(mysqli_num_rows($login_nasabah) > 0){
        $data = mysqli_fetch_assoc($login_nasabah);
        
        $_SESSION['cif']          = $data['cif'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap']; // Pastikan ini 'nama_lengkap'
        $_SESSION['id_nasabah']   = $data['id_nasabah'];
        $_SESSION['status']       = "login_nasabah";
        
        header("location:nasabah/index.php");
        
    } else {
        header("location:index.php?pesan=Username atau Password Salah!");
    }
}
?>