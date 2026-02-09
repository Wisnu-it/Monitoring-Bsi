<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['simpan_bayar'])){

    $id_pembiayaan = $_POST['id_pembiayaan'];
    $tgl_bayar     = $_POST['tgl_bayar'];
    $angsuran_ke   = $_POST['angsuran_ke'];
    $jumlah        = $_POST['jumlah'];
    $ket           = $_POST['ket'];

    // Query Insert ke tabel pembayaran
    $query = "INSERT INTO pembayaran 
              (id_pembiayaan, tanggal_bayar, jumlah_bayar, angsuran_ke, keterangan) 
              VALUES 
              ('$id_pembiayaan', '$tgl_bayar', '$jumlah', '$angsuran_ke', '$ket')";
    
    $run = mysqli_query($koneksi, $query);

    if($run){
        // Opsional: Logika Update status Kolektibilitas jadi 'Lancar' jika bayar (Bisa dikembangkan nanti)
        // mysqli_query($koneksi, "UPDATE pembiayaan SET kolektibilitas = 'Lancar' WHERE id_pembiayaan = '$id_pembiayaan'");

        header("location:transaksi.php?pesan=Setoran Berhasil Diinput!");
    } else {
        echo "Gagal menyimpan: " . mysqli_error($koneksi);
        echo "<br><a href='transaksi.php'>Kembali</a>";
    }
}
?>