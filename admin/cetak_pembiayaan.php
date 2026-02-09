<?php
include '../config/koneksi.php';

// Fungsi Format Tanggal Indonesia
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
    <title>Cetak Data Pembiayaan - BSI</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10pt; }
        .kop-surat { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; position: relative; }
        .logo-bsi { position: absolute; left: 0; top: 0; width: 120px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .center { text-align: center; }
        .right { text-align: right; }
        .footer-ttd { margin-top: 30px; width: 100%; }
        .ttd-box { float: right; width: 300px; text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="kop-surat">
        <h2 style="margin:0;">PT. BANK SYARIAH INDONESIA</h2>
        <h3 style="margin:0;">KCP BANJAR KERTAK HANYAR</h3>
        <p style="margin:5px 0 0 0;">Laporan Nominatif Pembiayaan Aktif</p>
    </div>

    <div style="margin-bottom: 10px;">
        <strong>Dicetak Oleh :</strong> Admin Collection<br>
        <strong>Tanggal :</strong> <?php echo tgl_indo(date('Y-m-d')); ?>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>No. Akad</th>
                <th>Nama Nasabah</th>
                <th>Produk</th>
                <th>Plafond (Cair)</th>
                <th>Tenor</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            /** * QUERY FILTER: 
             * Menggunakan NOT LIKE agar kategori 'gadai' dan 'cicil emas' tidak muncul di laporan ini
             */
            $query = mysqli_query($koneksi, "SELECT pembiayaan.*, nasabah.nama_lengkap 
                                            FROM pembiayaan 
                                            JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah 
                                            WHERE kategori_produk NOT LIKE '%gadai%' 
                                            AND kategori_produk NOT LIKE '%cicil%'
                                            ORDER BY id_pembiayaan DESC");

            while($row = mysqli_fetch_assoc($query)) :
            ?>
            <tr>
                <td class="center"><?php echo $no++; ?></td>
                <td class="center"><?php echo $row['no_akad']; ?></td>
                <td><?php echo $row['nama_lengkap']; ?></td>
                <td class="center"><?php echo $row['kategori_produk']; ?></td>
                <td class="right">Rp <?php echo number_format($row['jumlah_pembiayaan'], 0, ',', '.'); ?></td>
                <td class="center"><?php echo $row['tenor']; ?> Bulan</td>
            </tr>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($query) == 0): ?>
            <tr>
                <td colspan="6" class="center">Tidak ada data pembiayaan aktif.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer-ttd">
        <div style="float: left; width: 300px; text-align: center;">
            Mengetahui,<br>
            <strong>Branch Manager</strong>
            <br><br><br><br>
            ( ............................................ )
        </div>
        <div class="ttd-box">
            Banjarmasin, <?php echo tgl_indo(date('Y-m-d')); ?><br>
            <strong>Staff Collection</strong>
            <br><br><br><br>
            <strong>Admin Collection</strong>
        </div>
    </div>

</body>
</html>