<?php
include '../config/koneksi.php';

if(isset($_POST['update_gadai'])){

    $id       = $_POST['id_pembiayaan'];
    $berat    = $_POST['berat'];
    $karat    = $_POST['karat'];
    $taksiran = $_POST['taksiran'];
    $lokasi   = $_POST['lokasi'];

    // Query Update khusus kolom-kolom Gadai/Emas
    $query = "UPDATE pembiayaan SET 
              berat_emas = '$berat',
              karat_emas = '$karat',
              taksiran_harga = '$taksiran',
              lokasi_arsip_fisik = '$lokasi'
              WHERE id_pembiayaan = '$id'";
    
    $run = mysqli_query($koneksi, $query);

    if($run){
        header("location:data_gadai.php?pesan=Data Arsip Berhasil Diupdate");
    } else {
        echo "Gagal Update: " . mysqli_error($koneksi);
        echo "<br><a href='data_gadai.php'>Kembali</a>";
    }
}
?>