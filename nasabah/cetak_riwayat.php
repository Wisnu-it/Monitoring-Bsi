<?php
include '../config/koneksi.php';
session_start();

// 1. CEK LOGIN NASABAH
if($_SESSION['status'] != "login_nasabah"){
    header("location:../index.php");
    exit;
}

$id_pembiayaan = $_GET['id'];
$id_nasabah_login = $_SESSION['id_nasabah'];
$nama_nasabah = $_SESSION['nama'];

// 2. QUERY DATA PEMBIAYAAN (Validasi Pemilik)
$query_header = "SELECT * FROM pembiayaan 
                 WHERE id_pembiayaan = '$id_pembiayaan' 
                 AND id_nasabah = '$id_nasabah_login'";

$result_header = mysqli_query($koneksi, $query_header);
$data_akad = mysqli_fetch_assoc($result_header);

// Jika data tidak ditemukan
if(mysqli_num_rows($result_header) == 0){
    echo "<script>alert('Akses Ditolak!'); window.close();</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Riwayat Pembayaran</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 12pt; }
        .container { width: 100%; margin: 0 auto; }
        
        /* KOP SURAT */
        .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px solid black; margin-bottom: 20px; }
        
        /* TABEL DATA */
        .table-data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-data, .table-data th, .table-data td { border: 1px solid black; padding: 8px; }
        .table-data th { background-color: #f2f2f2; text-align: center; }
        
        /* INFO AKAD */
        .info-akad { width: 100%; margin-bottom: 20px; }
        .info-akad td { padding: 4px; vertical-align: top; }

        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="no-print" style="text-align: right; padding: 10px; background: #ddd;">
        <button onclick="window.print()" style="padding: 10px 20px; font-weight: bold; cursor: pointer;">🖨️ Cetak Bukti</button>
    </div>

    <div class="container">
        
        <table class="kop-table">
            <tr>
                <td style="width: 80%; text-align: center; vertical-align: middle; padding-bottom: 10px;">
                    <h2 style="margin: 0; text-transform: uppercase; font-size: 18pt;">PT. BANK SYARIAH INDONESIA</h2>
                    <h3 style="margin: 5px 0; font-size: 14pt;">KCP BANJAR KERTAK HANYAR</h3>
                    <p style="margin: 0; font-size: 12pt;">Laporan Riwayat Pembayaran Angsuran</p>
                </td>
                <td style="width: 20%; text-align: right;">
                    <img src="/monitoring-bsi/assets/logo.jpg" style="width: 160px; height: auto;">
                </td>
            </tr>
        </table>

        <table class="info-akad">
            <tr>
                <td width="20%"><strong>Nama Nasabah</strong></td>
                <td width="2%">:</td>
                <td><?php echo $nama_nasabah; ?></td>
                
                <td width="20%"><strong>Tanggal Cetak</strong></td>
                <td width="2%">:</td>
                <td><?php echo date('d F Y'); ?></td>
            </tr>
            <tr>
                <td><strong>No. Akad</strong></td>
                <td>:</td>
                <td><?php echo $data_akad['no_akad']; ?></td>
                
                <td><strong>Total Plafond</strong></td>
                <td>:</td>
                <td>Rp <?php echo number_format($data_akad['jumlah_pembiayaan'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td><strong>Produk</strong></td>
                <td>:</td>
                <td><?php echo $data_akad['kategori_produk']; ?></td>
                
                <td><strong>Tenor</strong></td>
                <td>:</td>
                <td><?php echo $data_akad['tenor']; ?> Bulan</td>
            </tr>
        </table>

        <h4 style="margin-bottom: 5px;">Rincian Transaksi:</h4>
        <table class="table-data">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Angsuran Ke-</th>
                    <th>Keterangan</th>
                    <th>Nominal Masuk (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Query Ambil Data Pembayaran
                $query_bayar = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE id_pembiayaan = '$id_pembiayaan' ORDER BY tanggal_bayar ASC");
                
                $no = 1;
                $total_masuk = 0;

                if(mysqli_num_rows($query_bayar) > 0) {
                    while($row = mysqli_fetch_assoc($query_bayar)) :
                        $total_masuk += $row['jumlah_bayar'];
                ?>
                <tr>
                    <td style="text-align:center;"><?php echo $no++; ?></td>
                    <td style="text-align:center;"><?php echo date('d/m/Y', strtotime($row['tanggal_bayar'])); ?></td>
                    <td style="text-align:center;"><?php echo $row['angsuran_ke']; ?></td>
                    <td><?php echo $row['keterangan']; ?></td>
                    <td style="text-align:right; font-weight:bold;">Rp <?php echo number_format($row['jumlah_bayar'], 0, ',', '.'); ?></td>
                </tr>
                <?php 
                    endwhile; 
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Belum ada data pembayaran.</td></tr>";
                }
                ?>
                
                <tr style="background-color: #f2f2f2;">
                    <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL SUDAH DIBAYAR</td>
                    <td style="text-align: right; font-weight: bold;">Rp <?php echo number_format($total_masuk, 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: bold;">SISA KEWAJIBAN</td>
                    <td style="text-align: right; font-weight: bold; color: red;">
                        Rp <?php echo number_format($data_akad['jumlah_pembiayaan'] - $total_masuk, 0, ',', '.'); ?>
                    </td>
                </tr>

            </tbody>
        </table>

        <div style="margin-top: 50px; text-align: right;">
            <p>Banjarmasin, <?php echo date('d F Y'); ?></p>
            <p style="margin-bottom: 70px;">Nasabah Yang Bersangkutan</p>
            <p><strong><?php echo $nama_nasabah; ?></strong></p>
        </div>

    </div>
    <script>window.onload = function() { window.print(); }</script>
</body>
</html>