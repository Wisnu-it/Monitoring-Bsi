<?php
/**
 * Logika Pemrosesan Transaksi Pembiayaan & Arsip Gadai
 * Mencakup: Create (Simpan), Update (Edit), dan Delete (Hapus)
 * Program Oleh: Wisnu Setia Budi
 */

session_start();
include '../config/koneksi.php';

// ===============================================================
// 1. PROSES SIMPAN AKAD BARU (Input Akad)
// ===============================================================
if (isset($_POST['simpan'])) {
    // Data Identitas Akad
    $id_nasabah = $_POST['id_nasabah'];
    $no_akad    = $_POST['no_akad'];
    $produk     = $_POST['kategori_produk'];
    $jumlah     = $_POST['jumlah'];
    $tenor      = $_POST['tenor'];
    $margin     = $_POST['margin_keuntungan'];

    // Data Penjadwalan
    $tgl_mulai  = $_POST['tgl_mulai'];
    $tgl_tempo  = $_POST['tgl_tempo'];

    // Data Spesifikasi Agunan Emas (Jika Kategori Gadai/Cicil)
    $berat      = !empty($_POST['berat']) ? $_POST['berat'] : 0;
    $karat      = !empty($_POST['karat']) ? $_POST['karat'] : 0;
    $lokasi     = !empty($_POST['lokasi']) ? $_POST['lokasi'] : '-';

    // Status Awal Pembiayaan Baru
    $kolek      = "Lancar";

    // Query Injeksi Data ke Tabel Pembiayaan
    $query_simpan = "INSERT INTO pembiayaan 
              (id_nasabah, no_akad, kategori_produk, jumlah_pembiayaan, tenor, margin_keuntungan, tanggal_mulai, tanggal_jatuh_tempo, kolektibilitas, berat_emas, karat_emas, lokasi_arsip_fisik)
              VALUES 
              ('$id_nasabah', '$no_akad', '$produk', '$jumlah', '$tenor', '$margin', '$tgl_mulai', '$tgl_tempo', '$kolek', '$berat', '$karat', '$lokasi')";

    if (mysqli_query($koneksi, $query_simpan)) {
        header("location:data_pembiayaan.php?pesan=Data Akad Baru Berhasil Disimpan");
    } else {
        echo "Error Sistem (Simpan): " . mysqli_error($koneksi);
    }
}

// ===============================================================
// 2. PROSES UPDATE DATA UMUM (Edit Status & Nominal di Data Pembiayaan)
// ===============================================================
if (isset($_POST['update'])) {
    $id     = $_POST['id_pembiayaan'];
    $kolek  = $_POST['kolektibilitas'];
    $jumlah = $_POST['jumlah'];

    $query_update_umum = "UPDATE pembiayaan SET 
                          kolektibilitas = '$kolek', 
                          jumlah_pembiayaan = '$jumlah' 
                          WHERE id_pembiayaan = '$id'";

    if (mysqli_query($koneksi, $query_update_umum)) {
        header("location:data_pembiayaan.php?pesan=Status Pembiayaan Berhasil Diperbarui");
    } else {
        echo "Error Sistem (Update Umum): " . mysqli_error($koneksi);
    }
}

// ===============================================================
// 3. PROSES UPDATE LOKASI ARSIP (Hanya Lokasi Saja)
// ===============================================================
if (isset($_POST['update_lokasi'])) {
    $id     = $_POST['id_pembiayaan'];
    $lokasi = $_POST['lokasi_arsip_fisik'];

    $query_lokasi = "UPDATE pembiayaan SET lokasi_arsip_fisik = '$lokasi' WHERE id_pembiayaan = '$id'";

    if (mysqli_query($koneksi, $query_lokasi)) {
        // Dialihkan kembali ke halaman Arsip Gadai
        header("location:data_gadai.php?pesan=Lokasi Simpan Fisik Berhasil Diupdate");
    } else {
        echo "Error Sistem (Update Lokasi): " . mysqli_error($koneksi);
    }
}

// ===============================================================
// 4. PROSES UPDATE FULL DETAIL GADAI (Fitur Edit di Menu Arsip Gadai)
// ===============================================================
if (isset($_POST['update_gadai'])) {
    $id     = $_POST['id_pembiayaan'];
    $akad   = $_POST['no_akad'];
    $jumlah = $_POST['jumlah'];
    $berat  = $_POST['berat'];
    $karat  = $_POST['karat'];
    $lokasi = $_POST['lokasi_arsip_fisik'];

    // Query pembaruan menyeluruh untuk data agunan emas
    $query_full_gadai = "UPDATE pembiayaan SET 
                         no_akad = '$akad', 
                         jumlah_pembiayaan = '$jumlah', 
                         berat_emas = '$berat', 
                         karat_emas = '$karat', 
                         lokasi_arsip_fisik = '$lokasi' 
                         WHERE id_pembiayaan = '$id'";

    if (mysqli_query($koneksi, $query_full_gadai)) {
        header("location:data_gadai.php?pesan=Detail Agunan Berhasil Diselaraskan");
    } else {
        echo "Error Sistem (Update Detail Gadai): " . mysqli_error($koneksi);
    }
}

// ===============================================================
// 5. PROSES HAPUS DATA PEMBIAYAAN UMUM
// ===============================================================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $hapus = mysqli_query($koneksi, "DELETE FROM pembiayaan WHERE id_pembiayaan = '$id'");

    if ($hapus) {
        header("location:data_pembiayaan.php?pesan=Data Pembiayaan Telah Dihapus dari Sistem");
    } else {
        header("location:data_pembiayaan.php?pesan=Gagal Menghapus Data Pembiayaan");
    }
}

// ===============================================================
// 6. PROSES HAPUS ARSIP GADAI (Redirect ke Arsip Gadai)
// ===============================================================
if (isset($_GET['hapus_gadai'])) {
    $id = $_GET['hapus_gadai'];
    $hapus_g = mysqli_query($koneksi, "DELETE FROM pembiayaan WHERE id_pembiayaan = '$id'");

    if ($hapus_g) {
        // Penting: Dialihkan ke data_gadai agar UX tetap terjaga
        header("location:data_gadai.php?pesan=Data Arsip Gadai Berhasil Dihapus");
    } else {
        header("location:data_gadai.php?pesan=Gagal Menghapus Data Arsip");
    }
}
?>