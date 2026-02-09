<?php
session_start();
include '../config/koneksi.php';
include '../config/fungsi_indonesia.php'; // Wajib ada untuk tanggal indo

// Cek Login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login_pegawai"){
    header("location:../index.php");
    exit;
}

$id_pembiayaan = $_GET['id'];
$id_pegawai    = $_SESSION['id_pegawai'];

// 1. AMBIL DATA
$query = "SELECT pembiayaan.*, nasabah.nama_lengkap, nasabah.alamat, nasabah.cif 
          FROM pembiayaan 
          JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah 
          WHERE id_pembiayaan = '$id_pembiayaan'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data){ echo "Data tidak ditemukan."; exit; }

// 2. AUTO LOG (Mencatat ke Riwayat Follow Up)
$today = date('Y-m-d');
// Cek apakah hari ini sudah cetak SP untuk akad ini? (Agar tidak duplikat)
$cek_log = mysqli_query($koneksi, "SELECT * FROM follow_up WHERE id_pembiayaan='$id_pembiayaan' AND metode_hubungi='Surat' AND DATE(tanggal_dihubungi)='$today'");

if(mysqli_num_rows($cek_log) == 0){
    $q_log = "INSERT INTO follow_up 
              (id_pembiayaan, id_pegawai, metode_hubungi, hasil_respon, janji_bayar, status_janji) 
              VALUES 
              ('$id_pembiayaan', '$id_pegawai', 'Surat', 'Mencetak Surat Peringatan (SP)', NULL, 'Menunggu')";
    mysqli_query($koneksi, $q_log);
}

$nomor_surat = "SP/" . $data['cif'] . "/" . date('m/Y');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak SP - <?php echo $data['nama_lengkap']; ?></title>
    <style>
        body { font-family: "Times New Roman", serif; font-size: 12pt; line-height: 1.6; padding: 40px; }
        .kop-table { width: 100%; border-bottom: 3px solid black; margin-bottom: 20px; border-collapse: collapse; }
        .no-print { text-align: right; padding: 10px; background: #eee; margin-bottom: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()" style="padding: 10px 20px; font-weight: bold; cursor: pointer;">🖨️ Cetak Surat</button>
    </div>

    <table class="kop-table">
        <tr>
            <td style="width: 80%; text-align: center;">
                <h2 style="margin: 0; text-transform: uppercase; font-size: 16pt;">PT. BANK SYARIAH INDONESIA</h2>
                <h3 style="margin: 0; font-size: 14pt;">KCP BANJAR KERTAK HANYAR</h3>
                <p style="margin: 0; font-size: 10pt;">Jl. Jend. A. Yani Km. 7, Kertak Hanyar, Kab. Banjar</p>
            </td>
            <td style="width: 20%; text-align: right;">
                <img src="/monitoring-bsi/assets/logo.jpg" style="width: 140px;">
            </td>
        </tr>
    </table>

    <p style="text-align: right;">Banjarmasin, <?php echo tgl_indo(date('Y-m-d')); ?></p>
    
    <table style="width: 100%;">
        <tr><td width="15%">Nomor</td><td>: <?php echo $nomor_surat; ?></td></tr>
        <tr><td>Perihal</td><td>: <strong>SURAT PERINGATAN (SP)</strong></td></tr>
    </table>

    <br>
    <p>Kepada Yth,<br>Bapak/Ibu <strong><?php echo $data['nama_lengkap']; ?></strong><br>di Tempat</p>

    <div style="text-align: justify;">
        <p>Assalamu’alaikum Wr. Wb.</p>
        
        <p>Berdasarkan catatan pembukuan kami hingga tanggal <strong><?php echo tgl_indo(date('Y-m-d')); ?></strong>, kami belum menerima pembayaran angsuran pembiayaan Bapak/Ibu dengan rincian sebagai berikut:</p>

        <table style="margin-left: 20px;">
            <tr><td width="160">Nomor Akad</td><td>: <strong><?php echo $data['no_akad']; ?></strong></td></tr>
            <tr><td>Jenis Pembiayaan</td><td>: <?php echo $data['kategori_produk']; ?></td></tr>
            <tr><td>Total Plafond</td><td>: Rp <?php echo number_format($data['jumlah_pembiayaan'], 0, ',', '.'); ?></td></tr>
            
            <tr><td>Jatuh Tempo</td><td>: <?php echo tgl_indo($data['tanggal_jatuh_tempo']); ?></td></tr>
            
            <tr><td>Status Kolektibilitas</td><td>: <strong><?php echo $data['kolektibilitas']; ?></strong></td></tr>
        </table>

        <p>Sehubungan dengan hal tersebut, kami <strong>MENGINGATKAN</strong> dan mengharapkan kerjasamanya untuk segera menyelesaikan kewajiban tunggakan tersebut.</p>
        
        <p>Apabila Bapak/Ibu telah melakukan pembayaran sebelum surat ini diterima, mohon surat ini diabaikan. Untuk informasi lebih lanjut, silakan menghubungi petugas kami di kantor BSI KCP Banjar Kertak Hanyar.</p>

        <p>Demikian surat peringatan ini kami sampaikan. Atas perhatian dan kerjasamanya kami ucapkan terima kasih.</p>
        
        <p>Wassalamu’alaikum Wr. Wb.</p>
    </div>
    
    <br><br><br>
    <div style="float: right; width: 40%; text-align: center;">
        <p>PT. Bank Syariah Indonesia<br>KCP Banjar Kertak Hanyar</p>
        <br><br><br><br>
        <p><strong><u>Branch Manager</u></strong></p>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>