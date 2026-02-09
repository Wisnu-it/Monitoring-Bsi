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
    <title>Cetak Laporan Follow Up</title>
    <style>
        body { font-family: "Times New Roman", serif; font-size: 12pt; }
        .container { width: 100%; margin: 0 auto; }
        .table-data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-data, .table-data th, .table-data td { border: 1px solid black; padding: 5px; }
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
                <td style="width: 80%; text-align: center; border: none;">
                    <h2 style="margin: 0; text-transform: uppercase; font-size: 18pt;">PT. BANK SYARIAH INDONESIA</h2>
                    <h3 style="margin: 5px 0; font-size: 14pt;">KCP BANJAR KERTAK HANYAR</h3>
                    <p style="margin: 0; font-size: 12pt;">Laporan Riwayat Follow Up Penagihan</p>
                </td>
                <td style="width: 20%; text-align: right; border: none;">
                    <img src="/monitoring-bsi/assets/logo.jpg" style="width: 140px; height: auto;">
                </td>
            </tr>
        </table>

        <p><strong>Dicetak Oleh :</strong> <?php echo $nama_saya; ?><br><strong>Tanggal :</strong> <?php echo tgl_indo(date('Y-m-d')); ?></p>

        <table class="table-data">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Waktu Hubungi</th>
                    <th width="20%">Nama Nasabah</th>
                    <th width="15%">Petugas</th>
                    <th width="10%">Metode</th>
                    <th width="25%">Hasil / Respon</th>
                    <th width="10%">Janji Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT follow_up.*, nasabah.nama_lengkap, pegawai.nama_lengkap AS nama_petugas 
                          FROM follow_up 
                          JOIN pembiayaan ON follow_up.id_pembiayaan = pembiayaan.id_pembiayaan 
                          JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah 
                          LEFT JOIN pegawai ON follow_up.id_pegawai = pegawai.id_pegawai
                          ORDER BY tanggal_dihubungi DESC";
                $result = mysqli_query($koneksi, $query);
                $no = 1;
                while($row = mysqli_fetch_assoc($result)) :
                ?>
                <tr>
                    <td style="text-align:center;"><?php echo $no++; ?></td>
                    <td style="text-align:center;">
                        <?php echo tgl_indo(date('Y-m-d', strtotime($row['tanggal_dihubungi']))); ?><br>
                        <small>Pukul <?php echo date('H:i', strtotime($row['tanggal_dihubungi'])); ?> WITA</small>
                    </td>
                    <td><?php echo $row['nama_lengkap']; ?></td>
                    <td style="text-align:center;"><?php echo !empty($row['nama_petugas']) ? $row['nama_petugas'] : 'Admin'; ?></td>
                    <td style="text-align:center;"><?php echo $row['metode_hubungi']; ?></td>
                    <td><?php echo $row['hasil_respon']; ?></td>
                    <td style="text-align:center;">
                        <?php echo ($row['janji_bayar'] != '0000-00-00' && $row['janji_bayar'] != NULL) ? tgl_indo($row['janji_bayar']) : '-'; ?>
                    </td>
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