<?php
session_start();
include '../config/koneksi.php';

// Tangkap data dari URL
$id_pembiayaan = $_GET['id'];
$id_pegawai    = $_SESSION['id_pegawai'];
$no_hp         = $_GET['hp'];
$nama_nasabah  = $_GET['nama'];
$no_akad       = $_GET['akad'];

// 1. CATAT KE DATABASE (AUTO LOG)
$hasil_auto = "Menghubungi nasabah via WhatsApp (Auto-Log)";
$query_log = "INSERT INTO follow_up 
              (id_pembiayaan, id_pegawai, metode_hubungi, hasil_respon, janji_bayar, status_janji) 
              VALUES 
              ('$id_pembiayaan', '$id_pegawai', 'WhatsApp', '$hasil_auto', NULL, 'Menunggu')";

mysqli_query($koneksi, $query_log);

// 2. REDIRECT KE WHATSAPP
$pesan_wa = "Assalamualaikum Bpk/Ibu " . $nama_nasabah . ", kami dari BSI KCP Banjar mengingatkan terkait pembiayaan akad " . $no_akad . " yang telah jatuh tempo. Mohon konfirmasinya. Terima kasih.";
$link_wa  = "https://wa.me/" . $no_hp . "?text=" . urlencode($pesan_wa);

// Lempar user ke WA
header("location:" . $link_wa);
?>