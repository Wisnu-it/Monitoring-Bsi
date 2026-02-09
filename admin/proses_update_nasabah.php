<?php
include '../config/koneksi.php';

// Cek apakah tombol update diklik?
if(isset($_POST['update_nasabah'])){

    $id             = $_POST['id_nasabah'];
    
    // 1. TANGKAP DATA UTAMA
    $cif            = $_POST['cif'];
    $no_rekening    = $_POST['no_rekening'];
    $nama_lengkap   = $_POST['nama_lengkap'];
    $pekerjaan      = $_POST['pekerjaan'];
    $nama_ibu       = $_POST['nama_ibu'];
    
    // 2. TANGKAP DATA KONTAK
    $no_hp          = $_POST['no_hp'];
    $alamat         = $_POST['alamat'];
    $alamat_aktif   = $_POST['alamat_aktif'];
    
    // 3. TANGKAP STATUS KYC (Valid/Invalid)
    $status_kyc     = $_POST['status_kyc'];
    
    // 4. TANGKAP KOORDINAT BARU (INI YANG BARU)
    // Agar saat admin menggeser lokasi atau mengedit koordinat, datanya berubah
    $latitude       = $_POST['latitude'];
    $longitude      = $_POST['longitude'];

    // 5. QUERY UPDATE (LENGKAP DENGAN LATITUDE & LONGITUDE)
    $query = "UPDATE nasabah SET 
              cif               = '$cif',
              no_rekening       = '$no_rekening',
              nama_lengkap      = '$nama_lengkap',
              pekerjaan         = '$pekerjaan',
              nama_ibu_kandung  = '$nama_ibu',
              no_hp             = '$no_hp',
              alamat            = '$alamat',
              alamat_aktif      = '$alamat_aktif',
              status_kyc        = '$status_kyc',
              latitude          = '$latitude',
              longitude         = '$longitude'
              WHERE id_nasabah  = '$id'";
    
    $hasil = mysqli_query($koneksi, $query);

    // 6. REDIRECT
    if($hasil){
        header("location:data_nasabah.php?pesan=Data Nasabah Berhasil Diupdate");
    } else {
        echo "Gagal update: " . mysqli_error($koneksi);
    }
}
?>