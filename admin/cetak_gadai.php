<?php
include '../config/koneksi.php';
session_start();
if($_SESSION['status'] != "login_pegawai"){ header("location:../index.php"); }
$nama_saya = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Arsip Gadai</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 12pt; }
        .container { width: 100%; margin: 0 auto; }
        .table-data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-data, .table-data th, .table-data td { border: 1px solid black; padding: 8px; }
        .table-data th { background-color: #f2f2f2; text-align: center; }
        .signature { margin-top: 50px; width: 100%; display: flex; justify-content: space-between; }
        .box-ttd { width: 40%; text-align: center; }
        .box-ttd p { margin-bottom: 70px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: right; padding: 10px; background: #ddd;">
        <button onclick="window.print()" style="padding: 10px 20px; font-weight: bold; cursor: pointer;">🖨️ Cetak PDF</button>
    </div>
    <div class="container">
        
        <table style="width: 100%; border-collapse: collapse; border-bottom: 3px solid black; margin-bottom: 20px;">
            <tr>
                <td style="width: 20%; text-align: left; vertical-align: middle; padding-bottom: 10px; border: none;">
                    <img src="/monitoring-bsi/assets/logo.jpg" style="width: 130px; height: auto;">
                </td>
                <td style="width: 60%; text-align: center; vertical-align: middle; padding-bottom: 10px; border: none;">
                    <h2 style="margin: 0; text-transform: uppercase; font-size: 18pt;">PT. BANK SYARIAH INDONESIA</h2>
                    <h3 style="margin: 5px 0; font-size: 14pt;">KCP BANJAR KERTAK HANYAR</h3>
                    <p style="margin: 0; font-size: 12pt;">Laporan Arsip & Lokasi Gadai Emas</p>
                </td>
                <td style="width: 20%; border: none;">&nbsp;</td>
            </tr>
        </table>

        <p><strong>Dicetak Oleh :</strong> <?php echo $nama_saya; ?><br><strong>Tanggal :</strong> <?php echo date('d F Y'); ?></p>

        <table class="table-data">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>No. SBGE / Akad</th>
                    <th>Nama Nasabah</th>
                    <th>Berat Emas</th>
                    <th>Taksiran Harga</th>
                    <th>Lokasi Arsip</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT pembiayaan.*, nasabah.nama_lengkap FROM pembiayaan JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah WHERE kategori_produk IN ('Gadai', 'Cicil Emas') ORDER BY lokasi_arsip_fisik ASC";
                $result = mysqli_query($koneksi, $query);
                $no = 1;
                while($row = mysqli_fetch_assoc($result)) :
                ?>
                <tr>
                    <td style="text-align:center;"><?php echo $no++; ?></td>
                    <td><?php echo $row['no_akad']; ?></td>
                    <td><?php echo $row['nama_lengkap']; ?></td>
                    <td style="text-align:center;"><?php echo $row['berat_emas']; ?> Gram</td>
                    <td style="text-align:right;">Rp <?php echo number_format($row['taksiran_harga'], 0, ',', '.'); ?></td>
                    <td style="text-align:center; font-weight:bold;"><?php echo $row['lokasi_arsip_fisik']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="signature">
            <div class="box-ttd">Mengetahui,<br><strong>Branch Manager</strong><p>_______________________</p>( ......................................... )</div>
            <div class="box-ttd">Banjarmasin, <?php echo date('d F Y'); ?><br><strong>Petugas Arsip</strong><p>_______________________</p><strong><?php echo $nama_saya; ?></strong></div>
        </div>
    </div>
    <script>window.onload = function() { window.print(); }</script>
</body>
</html>