<?php
// Matikan error warning agar tampilan surat bersih saat diprint
error_reporting(0);

include '../config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data detail (Join tabel pembiayaan dan nasabah)
// nasabah.* memastikan semua kolom seperti 'alamat' dan 'pekerjaan' ikut terambil
$query = "SELECT pembiayaan.*, nasabah.* FROM pembiayaan 
          JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah 
          WHERE id_pembiayaan = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$data) {
    echo "<h3 style='text-align:center; color:red;'>Data Pembiayaan Tidak Ditemukan!</h3>";
    exit;
}

// === LOGIKA PERBAIKAN KOLOM (Mencegah Undefined Key) ===
// Cek kolom NIK
$nik_nasabah = isset($data['nik']) ? $data['nik'] : (isset($data['no_ktp']) ? $data['no_ktp'] : '-');

// Perbaikan Alamat: Gunakan kolom 'alamat' sesuai database
$alamat_nasabah = !empty($data['alamat']) ? $data['alamat'] : (!empty($data['alamat_ktp']) ? $data['alamat_ktp'] : '-');

// Perbaikan Pekerjaan: Gunakan kolom 'pekerjaan' sesuai database
$pekerjaan_nasabah = !empty($data['pekerjaan']) ? $data['pekerjaan'] : '-';
// ================================================================

// Fungsi Format Tanggal Indonesia
function tgl_indo($tanggal){
    if(empty($tanggal) || $tanggal == '0000-00-00') return '-';
    $bulan = array (
        1 =>   'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Perjanjian - <?php echo $data['no_akad']; ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; margin: 40px; color: #000; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double black; padding-bottom: 10px; }
        .judul { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 30px; margin-top: 20px;}
        .konten { margin-bottom: 20px; text-align: justify; line-height: 1.6; }
        .tabel-info { width: 100%; margin-left: 20px; margin-bottom: 10px; }
        .tabel-info td { vertical-align: top; padding: 3px; }
        .ttd-area { margin-top: 60px; display: flex; justify-content: space-between; }
        .ttd-box { text-align: center; width: 250px; }
        
        @media print {
            .no-print { display: none; }
        }
        .btn-print {
            background: #28a745; color: white; padding: 10px 20px; 
            text-decoration: none; border-radius: 5px; font-family: Arial; font-weight: bold;
            position: fixed; top: 20px; right: 20px; box-shadow: 0px 0px 5px rgba(0,0,0,0.3);
            z-index: 9999;
        }
        .btn-print:hover { background: #218838; }
    </style>
</head>
<body>

    <a href="#" onclick="window.print()" class="btn-print no-print">🖨️ Cetak Surat</a>

    <div class="header">
        <h2 style="margin:0;">PT BANK SYARIAH INDONESIA</h2>
        <h3 style="margin:0;">KCP BANJAR KERTAK HANYAR</h3>
        <small>Jl. Ahmad Yani Km 7, Kertak Hanyar, Kab. Banjar, Kalimantan Selatan</small>
    </div>

    <div class="judul">
        SURAT PERJANJIAN PEMBIAYAAN<br>
        Nomor: <?php echo $data['no_akad']; ?>
    </div>

    <div class="konten">
        <p>Pada hari ini, tanggal <strong><?php echo tgl_indo($data['tanggal_mulai']); ?></strong>, yang bertanda tangan di bawah ini:</p>
        
        <table class="tabel-info">
            <tr>
                <td width="130">Nama</td>
                <td>: <strong>Pimpinan Cabang BSI KCP Banjar Kertak Hanyar</strong></td>
            </tr>
            <tr>
                <td>Alamat Kantor</td>
                <td>: Jl. Ahmad Yani Km 7, Kertak Hanyar</td>
            </tr>
            <tr>
                <td colspan="2">Bertindak untuk dan atas nama <strong>PT Bank Syariah Indonesia</strong>, selanjutnya disebut sebagai <strong>PIHAK PERTAMA (BANK)</strong>.</td>
            </tr>
        </table>

        <table class="tabel-info">
            <tr>
                <td width="130">Nama Nasabah</td>
                <td>: <strong><?php echo $data['nama_lengkap']; ?></strong></td>
            </tr>
            <tr>
                <td>NIK / KTP</td>
                <td>: <?php echo $nik_nasabah; ?></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: <?php echo $alamat_nasabah; ?></td>
            </tr>
            <tr>
                <td>Pekerjaan</td>
                <td>: <?php echo $pekerjaan_nasabah; ?></td>
            </tr>
            <tr>
                <td colspan="2">Bertindak untuk dan atas nama diri sendiri, selanjutnya disebut sebagai <strong>PIHAK KEDUA (NASABAH)</strong>.</td>
            </tr>
        </table>

        <p>Kedua belah pihak telah sepakat untuk mengadakan perjanjian pembiayaan dengan rincian sebagai berikut:</p>

        <table class="tabel-info" style="border: 1px solid #000; padding: 15px; width: 95%;">
            <tr>
                <td width="180"><strong>Kategori Akad</strong></td>
                <td>: <?php echo $data['kategori_produk']; ?></td>
            </tr>
            <tr>
                <td><strong>Jumlah Pembiayaan</strong></td>
                <td>: Rp <?php echo number_format($data['jumlah_pembiayaan'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td><strong>Jangka Waktu (Tenor)</strong></td>
                <td>: <?php echo $data['tenor']; ?> Bulan</td>
            </tr>
            <tr>
                <td><strong>Tanggal Jatuh Tempo</strong></td>
                <td>: <?php echo tgl_indo($data['tanggal_jatuh_tempo']); ?></td>
            </tr>
            <tr>
                <td><strong>Margin Keuntungan</strong></td>
                <td>: <?php echo $data['margin_keuntungan']; ?>%</td>
            </tr>
        </table>

        <p>Demikian surat perjanjian ini dibuat dan ditandatangani oleh kedua belah pihak dalam keadaan sadar, sehat jasmani dan rohani, serta tanpa adanya paksaan dari pihak manapun.</p>
    </div>

    <div class="ttd-area">
        <div class="ttd-box">
            <p>PIHAK PERTAMA<br>(Bank Syariah Indonesia)</p>
            <br><br><br><br>
            <p>( __________________ )</p>
        </div>
        
        <div class="ttd-box">
            <p>PIHAK KEDUA<br>(Nasabah)</p>
            <br><br><br><br>
            <p>( <strong><?php echo $data['nama_lengkap']; ?></strong> )</p>
        </div>
    </div>

</body>
</html>