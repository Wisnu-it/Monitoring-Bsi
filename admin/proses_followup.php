<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['simpan_followup'])){

    // Tangkap data dari form
    $id_pembiayaan = $_POST['id_pembiayaan'];
    $metode        = $_POST['metode'];
    $hasil         = $_POST['hasil'];
    $janji_bayar   = $_POST['janji_bayar']; 
    $status_janji  = $_POST['status_janji'];
    $id_pegawai    = $_SESSION['id_pegawai']; 

    // --- VALIDASI TAMBAHAN ---
    // Jika tanggal kosong, tendang balik ke halaman sebelumnya
    if(empty($janji_bayar)) {
        header("location:monitoring.php?pesan=Gagal! Tanggal Janji Bayar Wajib Diisi.");
        exit; // Stop kode di sini agar tidak lanjut ke error SQL
    }

    // Jika lolos validasi, lanjut simpan
    $query = "INSERT INTO follow_up 
              (id_pembiayaan, id_pegawai, metode_hubungi, hasil_respon, janji_bayar, status_janji) 
              VALUES 
              ('$id_pembiayaan', '$id_pegawai', '$metode', '$hasil', '$janji_bayar', '$status_janji')";
    
    $run = mysqli_query($koneksi, $query);

    if($run){
        header("location:monitoring.php?pesan=Laporan Follow Up Berhasil Disimpan");
    } else {
        // Jika masih error SQL, tampilkan pesan tapi jangan halaman putih
        echo "Gagal menyimpan: " . mysqli_error($koneksi);
        echo "<br><a href='monitoring.php'>Kembali</a>";
    }
}
?>