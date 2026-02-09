<?php
include '../config/koneksi.php';
include '../config/fungsi_indonesia.php';
session_start();
if($_SESSION['status'] != "login_pegawai"){ header("location:../index.php"); }

$id_saya = $_SESSION['id_pegawai'];
$nama_saya = $_SESSION['nama'];

// HAPUS FILTER BULAN (Agar semua data muncul)
// $bulan_ini = date('m'); 
// $tahun_ini = date('Y');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Logbook Kegiatan</title>
    <style>
        body { font-family: "Times New Roman", serif; font-size: 12pt; padding: 20px 40px; }
        
        @media print {
            @page { margin: 0; size: auto; }
            body { margin: 1cm; }
            .no-print { display: none; }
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
                <td style="width: 20%; text-align: center; border: none;">
                    <img src="/monitoring-bsi/assets/logo.jpg" style="width: 120px; height: auto;">
                </td>
                <td style="width: 60%; text-align: center; border: none;">
                    <h2 style="margin: 0; text-transform: uppercase; font-size: 18pt;">PT. BANK SYARIAH INDONESIA</h2>
                    <h3 style="margin: 5px 0; font-size: 14pt;">KCP BANJAR KERTAK HANYAR</h3>
                    <p style="margin: 0; font-size: 11pt;">Laporan Logbook Kegiatan Harian Pegawai / Magang</p>
                </td>
                <td style="width: 20%; border: none;">&nbsp;</td>
            </tr>
        </table>

        <p><strong>Nama Pegawai :</strong> <?php echo $nama_saya; ?><br><strong>Periode Cetak :</strong> Semua Riwayat</p>

        <table class="table-data">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Tanggal</th>
                    <th width="15%">Waktu</th>
                    <th width="35%">Uraian Kegiatan</th>
                    <th width="25%">Output / Hasil</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // QUERY TANPA FILTER BULAN (Menampilkan Semua Data Punya User Ini)
                $query = "SELECT * FROM logbook_harian WHERE id_pegawai = '$id_saya' ORDER BY tanggal DESC";
                
                $result = mysqli_query($koneksi, $query);
                $no = 1;
                
                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)) :
                ?>
                <tr>
                    <td style="text-align: center;"><?php echo $no++; ?></td>
                    <td style="text-align: center;"><?php echo tgl_indo($row['tanggal']); ?></td>
                    <td style="text-align: center;"><?php echo date('H:i', strtotime($row['waktu_mulai'])); ?> - <?php echo date('H:i', strtotime($row['waktu_selesai'])); ?></td>
                    <td><?php echo nl2br($row['aktivitas']); ?></td>
                    <td><?php echo $row['output_hasil']; ?></td>
                </tr>
                <?php endwhile; 
                } else { 
                    echo "<tr><td colspan='5' style='text-align:center;'>Belum ada data logbook sama sekali.</td></tr>"; 
                }
                ?>
            </tbody>
        </table>

        <div class="signature">
            <div class="box-ttd">Mengetahui,<br><strong>Branch Manager / Mentor</strong><p>_______________________</p>( ......................................... )</div>
            <div class="box-ttd">Banjarmasin, <?php echo tgl_indo(date('Y-m-d')); ?><br><strong>Yang Membuat Laporan</strong><p>_______________________</p><strong><?php echo $nama_saya; ?></strong></div>
        </div>
    </div>
    <script>window.onload = function() { window.print(); }</script>
</body>
</html>