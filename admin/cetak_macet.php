<?php
include '../config/koneksi.php';
include '../config/fungsi_indonesia.php';
session_start();
if($_SESSION['status'] != "login_pegawai"){ header("location:../index.php"); }
$nama_saya = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan NPF</title>
    <style>
        /* Mengatur Font Utama */
        body { 
            font-family: "Times New Roman", serif; 
            font-size: 12pt; 
            padding: 20px 40px; /* Memberi jarak agar tidak mepet pinggir kertas */
        }
        
        /* CSS KHUSUS PRINT: Menghilangkan Header/Footer Bawaan Browser */
        @media print {
            @page {
                margin: 0; /* Hilangkan margin bawaan browser */
                size: auto;
            }
            body {
                margin: 1cm; /* Beri margin sendiri di body */
            }
            .no-print { 
                display: none; 
            }
        }

        .container { width: 100%; margin: 0 auto; }
        .table-data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-data, .table-data th, .table-data td { border: 1px solid black; padding: 6px; }
        .table-data th { background-color: #f2f2f2; text-align: center; }
        .signature { margin-top: 50px; width: 100%; display: flex; justify-content: space-between; }
        .box-ttd { width: 40%; text-align: center; }
        .box-ttd p { margin-bottom: 70px; }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: right; padding: 10px; background: #ddd; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-weight: bold; cursor: pointer;">🖨️ Cetak PDF</button>
    </div>
    
    <div class="container">
        
        <table style="width: 100%; border-collapse: collapse; border-bottom: 3px solid black; margin-bottom: 20px;">
            <tr>
                <td style="width: 20%; text-align: center; vertical-align: middle; border: none;">
                    <img src="/monitoring-bsi/assets/logo.jpg" style="width: 120px; height: auto;">
                </td>

                <td style="width: 60%; text-align: center; vertical-align: middle; border: none;">
                    <h2 style="margin: 0; text-transform: uppercase; font-size: 18pt;">PT. BANK SYARIAH INDONESIA</h2>
                    <h3 style="margin: 5px 0; font-size: 14pt;">KCP BANJAR KERTAK HANYAR</h3>
                    <p style="margin: 0; font-size: 11pt;">Laporan Monitoring Nasabah Bermasalah (NPF)</p>
                </td>

                <td style="width: 20%; border: none;">&nbsp;</td>
            </tr>
        </table>
        <p><strong>Dicetak Oleh :</strong> <?php echo $nama_saya; ?><br><strong>Tanggal :</strong> <?php echo tgl_indo(date('Y-m-d')); ?></p>

        <table class="table-data">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Nasabah</th>
                    <th>No. Akad</th>
                    <th>Produk</th>
                    <th>Jatuh Tempo</th>
                    <th>Kolektibilitas</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT pembiayaan.*, nasabah.nama_lengkap FROM pembiayaan JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah WHERE kolektibilitas != 'Lancar' ORDER BY kolektibilitas DESC";
                $result = mysqli_query($koneksi, $query);
                $no = 1;
                if(mysqli_num_rows($result) == 0) { echo "<tr><td colspan='6' style='text-align:center;'>Nihil (Tidak ada nasabah macet)</td></tr>"; }
                while($row = mysqli_fetch_assoc($result)) :
                ?>
                <tr>
                    <td style="text-align:center;"><?php echo $no++; ?></td>
                    <td><?php echo $row['nama_lengkap']; ?></td>
                    <td><?php echo $row['no_akad']; ?></td>
                    <td style="text-align:center;"><?php echo $row['kategori_produk']; ?></td>
                    <td style="text-align:center;"><?php echo tgl_indo($row['tanggal_jatuh_tempo']); ?></td>
                    <td style="text-align:center; font-weight:bold; color:red;"><?php echo $row['kolektibilitas']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="signature">
            <div class="box-ttd">Mengetahui,<br><strong>Branch Manager</strong><p>_______________________</p>( ......................................... )</div>
            <div class="box-ttd">Banjarmasin, <?php echo tgl_indo(date('Y-m-d')); ?><br><strong>Staff Collection</strong><p>_______________________</p><strong><?php echo $nama_saya; ?></strong></div>
        </div>
    </div>
    
    <script>window.onload = function() { window.print(); }</script>
</body>
</html>