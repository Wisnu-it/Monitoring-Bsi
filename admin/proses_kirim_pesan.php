<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['kirim_pesan'])){
    $id_nasabah = $_POST['id_nasabah'];
    $judul      = $_POST['judul'];
    $isi        = $_POST['isi'];
    $pengirim   = "Admin Collection";
    
    // Ambil ID Pembiayaan untuk log history
    $q_pem = mysqli_query($koneksi, "SELECT id_pembiayaan FROM pembiayaan WHERE id_nasabah='$id_nasabah' LIMIT 1");
    $d_pem = mysqli_fetch_assoc($q_pem);
    $id_pembiayaan = $d_pem['id_pembiayaan'];
    $id_pegawai = $_SESSION['id_pegawai'];

    // 1. KIRIM PESAN KE KOTAK MASUK NASABAH
    $query = "INSERT INTO pesan (id_nasabah, pengirim, judul, isi_pesan) VALUES ('$id_nasabah', '$pengirim', '$judul', '$isi')";
    
    if(mysqli_query($koneksi, $query)){
        
        // 2. AUTO LOG KE RIWAYAT FOLLOW UP (DENGAN LABEL BARU)
        $log = "Mengirim Pesan Inbox: $judul";
        
        // PERUBAHAN DI SINI: Ganti 'Telepon' jadi 'Pesan Aplikasi'
        mysqli_query($koneksi, "INSERT INTO follow_up (id_pembiayaan, id_pegawai, metode_hubungi, hasil_respon, status_janji) VALUES ('$id_pembiayaan', '$id_pegawai', 'Pesan Aplikasi', '$log', 'Menunggu')");

        header("location:monitoring.php?pesan=Pesan terkirim dan tercatat sebagai Pesan Aplikasi.");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>