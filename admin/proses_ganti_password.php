<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['ganti'])){
    $id_pegawai = $_SESSION['id_pegawai'];
    $lama       = md5($_POST['pass_lama']);
    $baru       = md5($_POST['pass_baru']);
    $konfirmasi = md5($_POST['konfirmasi']);

    // 1. Cek Password Lama
    $cek = mysqli_query($koneksi, "SELECT password FROM pegawai WHERE id_pegawai='$id_pegawai'");
    $data = mysqli_fetch_assoc($cek);

    if($data['password'] != $lama){
        header("location:ganti_password.php?pesan=Password Lama Salah!");
        exit;
    }

    // 2. Cek Konfirmasi Password
    if($baru != $konfirmasi){
        header("location:ganti_password.php?pesan=Konfirmasi Password Tidak Cocok!");
        exit;
    }

    // 3. Update Password
    $update = mysqli_query($koneksi, "UPDATE pegawai SET password='$baru' WHERE id_pegawai='$id_pegawai'");

    if($update){
        header("location:ganti_password.php?pesan=sukses");
    } else {
        header("location:ganti_password.php?pesan=Gagal update database");
    }
}
?>