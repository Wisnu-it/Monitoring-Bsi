<?php
include '../config/koneksi.php';

function tgl_indo($tanggal){
    if(empty($tanggal) || $tanggal == '0000-00-00') return '-';
    $bulan = array (1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Nasabah - Bank BSI</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 10pt; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .logo-placeholder { font-weight: bold; font-size: 14pt; color: #00897b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        .center { text-align: center; }
        .footer-ttd { margin-top: 40px; }
        .ttd-box { float: right; width: 300px; text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <div class="logo-placeholder">PT BANK SYARIAH INDONESIA</div>
        <div style="font-size: 11pt; font-weight: bold;">KCP BANJAR KERTAK HANYAR</div>
        <div style="font-size: 9pt;">Jl. Ahmad Yani Km 7, Kertak Hanyar, Kab. Banjar, Kalimantan Selatan</div>
        <div style="margin-top: 10px; font-weight: bold; text-decoration: underline;">LAPORAN DATA NASABAH & VALIDASI KYC</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Identitas (CIF/NIK)</th>
                <th>No. Rekening</th>
                <th>Nama & TTL Nasabah</th>
                <th>Pekerjaan & Ibu Kandung</th>
                <th>Alamat Domisili Aktif</th>
                <th>Status KYC</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM nasabah ORDER BY id_nasabah DESC");
            while($row = mysqli_fetch_assoc($query)) :
            ?>
            <tr>
                <td class="center"><?php echo $no++; ?></td>
                <td>
                    <b>CIF:</b> <?php echo $row['cif']; ?><br>
                    <b>NIK:</b> <?php echo !empty($row['nik']) ? $row['nik'] : '-'; ?>
                </td>
                <td class="center"><?php echo !empty($row['no_rekening']) ? $row['no_rekening'] : '-'; ?></td>
                <td>
                    <b><?php echo $row['nama_lengkap']; ?></b><br>
                    <small><?php echo $row['tempat_lahir']; ?>, <?php echo tgl_indo($row['tanggal_lahir']); ?></small>
                </td>
                <td>
                    <b>Pekerjaan:</b> <?php echo $row['pekerjaan']; ?><br>
                    <b>Ibu:</b> <?php echo $row['nama_ibu_kandung']; ?>
                </td>
                <td><?php echo $row['alamat_aktif']; ?></td>
                <td class="center">
                    <span style="font-weight: bold; color: <?php echo $row['status_kyc'] == 'valid' ? 'green' : 'orange'; ?>">
                        <?php echo strtoupper($row['status_kyc']); ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="footer-ttd">
        <div style="float: left; width: 300px; text-align: center;">
            Mengetahui,<br><b>Branch Manager</b><br><br><br><br><br>
            ( ............................................ )
        </div>
        <div class="ttd-box">
            Banjarmasin, <?php echo tgl_indo(date('Y-m-d')); ?><br><b>Admin Collection</b><br><br><br><br><br>
            <b>Wisnu Setia Budi</b>
        </div>
    </div>
</body>
</html>