<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['ganti'])){
    $id_nasabah = $_SESSION['id_nasabah'];
    $lama       = md5($_POST['pass_lama']);
    $baru       = md5($_POST['pass_baru']);
    $konfirmasi = md5($_POST['konfirmasi']);

    // Cek Password Lama di tabel nasabah
    $cek = mysqli_query($koneksi, "SELECT password FROM nasabah WHERE id_nasabah='$id_nasabah'");
    $data = mysqli_fetch_assoc($cek);

    if($data['password'] != $lama){
        header("location:ganti_password.php?pesan=Password Lama Salah!");
        exit;
    }

    if($baru != $konfirmasi){
        header("location:ganti_password.php?pesan=Password Baru Tidak Cocok!");
        exit;
    }

    $update = mysqli_query($koneksi, "UPDATE nasabah SET password='$baru' WHERE id_nasabah='$id_nasabah'");

    if($update){
        header("location:ganti_password.php?pesan=sukses");
    }
}
?>