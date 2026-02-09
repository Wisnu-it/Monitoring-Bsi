<?php
include '../config/koneksi.php';

if(isset($_GET['id']) && isset($_GET['cif'])){
    $id = $_GET['id'];
    $cif = $_GET['cif'];
    
    // Password default = Nomor CIF (di-MD5)
    $password_default = md5($cif);
    
    $query = "UPDATE nasabah SET password = '$password_default' WHERE id_nasabah = '$id'";
    $run = mysqli_query($koneksi, $query);
    
    if($run){
        header("location:data_nasabah.php?pesan=Password Berhasil Direset Menjadi Default (No CIF)");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>