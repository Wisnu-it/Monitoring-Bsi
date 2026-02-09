<?php
/**
 * File: cetak_kwitansi.php
 * Lokasi: admin/cetak_kwitansi.php
 */
include '../config/koneksi.php';

$id = $_GET['id'];

// Query mengambil 1 data spesifik berdasarkan id_pembayaran
$query = mysqli_query($koneksi, "SELECT pembayaran.*, pembiayaan.no_akad, nasabah.nama_lengkap 
                                 FROM pembayaran 
                                 JOIN pembiayaan ON pembayaran.id_pembiayaan = pembiayaan.id_pembiayaan
                                 JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah
                                 WHERE id_pembayaran = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kwitansi - <?php echo $data['no_akad']; ?></title>
    <style>
        body { font-family: 'Courier New', monospace; width: 80mm; padding: 5mm; font-size: 10pt; }
        .header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 5px; margin-bottom: 10px; }
        table { width: 100%; }
        .total { font-weight: bold; font-size: 12pt; border-top: 1px solid #000; margin-top: 10px; padding-top: 5px; }
        .footer { text-align: center; margin-top: 20px; font-size: 8pt; border-top: 1px dashed #000; padding-top: 5px; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <strong>PT BANK SYARIAH INDONESIA</strong><br>
        KCP BANJAR KERTAK HANYAR<br>
        BUKTI SETORAN ANGSURAN
    </div>
    <table>
        <tr><td>Tanggal</td><td>: <?php echo date('d/m/Y', strtotime($data['tanggal_bayar'])); ?></td></tr>
        <tr><td>Nasabah</td><td>: <?php echo strtoupper($data['nama_lengkap']); ?></td></tr>
        <tr><td>No. Akad</td><td>: <?php echo $data['no_akad']; ?></td></tr>
        <tr><td>Angsuran</td><td>: Ke-<?php echo $data['angsuran_ke']; ?></td></tr>
    </table>
    <div class="total">
        NOMINAL: Rp <?php echo number_format($data['jumlah_bayar'], 0, ',', '.'); ?>
    </div>
    <div class="footer">
        Terima Kasih Atas Pembayaran Anda.<br>
        Simpan bukti ini sebagai tanda terima sah.
    </div>
</body>
</html>