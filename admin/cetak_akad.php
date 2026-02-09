<?php
include '../config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil Data Lengkap Berdasarkan ID
$query = "SELECT pembiayaan.*, nasabah.* FROM pembiayaan 
          JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah 
          WHERE pembiayaan.id_pembiayaan='$id'";
$result = mysqli_query($koneksi, $query);
$data   = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if(!$data){ die("Data tidak ditemukan"); }

// Format Tanggal Indonesia
function tgl_indo($tanggal){
	$bulan = array (
		1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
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
    <title>Cetak Akad - <?php echo $data['nama_lengkap']; ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; margin: 40px; line-height: 1.6; }
        .header { text-align: center; border-bottom: 3px double black; padding-bottom: 10px; margin-bottom: 20px; }
        .header h3 { margin: 0; text-transform: uppercase; }
        .header p { margin: 0; }
        
        .judul-surat { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 20px; text-transform: uppercase; }
        .nomor-surat { text-align: center; margin-top: -20px; margin-bottom: 20px; }
        
        .content { text-align: justify; }
        .data-table { width: 100%; margin-left: 20px; margin-bottom: 10px; }
        .data-table td { vertical-align: top; padding: 2px; }
        
        .ttd-area { margin-top: 50px; width: 100%; display: flex; justify-content: space-between; }
        .ttd-box { width: 40%; text-align: center; }
        .ttd-box p { margin-bottom: 80px; } /* Ruang Tanda Tangan */
        
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #28a745; color: white; border: none;">Cetak Dokumen</button>
    </div>

    <div class="header">
        <h3>PT. BANK SYARIAH INDONESIA</h3>
        <p>Kantor Cabang Pembantu Banjar Kertak Hanyar</p>
        <p>Jl. Jenderal Ahmad Yani Km. 7, Banjarmasin</p>
    </div>

    <div class="judul-surat">SURAT PERJANJIAN AKAD PEMBIAYAAN</div>
    <div class="nomor-surat">Nomor Akad: <?php echo $data['no_akad']; ?></div>

    <div class="content">
        <p>Pada hari ini, <strong><?php echo tgl_indo(date('Y-m-d')); ?></strong>, kami yang bertanda tangan di bawah ini:</p>
        
        <table class="data-table">
            <tr>
                <td width="30">I.</td>
                <td width="150">Nama Perusahaan</td>
                <td>: <strong>PT. BANK SYARIAH INDONESIA</strong></td>
            </tr>
            <tr>
                <td></td>
                <td>Alamat</td>
                <td>: Banjar Kertak Hanyar</td>
            </tr>
            <tr>
                <td colspan="3">Dalam hal ini bertindak untuk dan atas nama Bank Syariah Indonesia, selanjutnya disebut <strong>PIHAK PERTAMA (BANK)</strong>.</td>
            </tr>
        </table>

        <table class="data-table" style="margin-top: 10px;">
            <tr>
                <td width="30">II.</td>
                <td width="150">Nama Nasabah</td>
                <td>: <strong><?php echo strtoupper($data['nama_lengkap']); ?></strong></td>
            </tr>
            <tr>
                <td></td>
                <td>No. KTP / CIF</td>
                <td>: <?php echo $data['cif']; ?></td>
            </tr>
            <tr>
                <td></td>
                <td>Pekerjaan</td>
                <td>: <?php echo $data['pekerjaan']; ?></td>
            </tr>
            <tr>
                <td></td>
                <td>Alamat</td>
                <td>: <?php echo $data['alamat']; ?></td>
            </tr>
            <tr>
                <td colspan="3">Dalam hal ini bertindak untuk diri sendiri, selanjutnya disebut <strong>PIHAK KEDUA (NASABAH)</strong>.</td>
            </tr>
        </table>

        <p>Kedua belah pihak sepakat untuk mengadakan Perjanjian Pembiayaan dengan ketentuan sebagai berikut:</p>

        <table class="data-table" style="border: 1px solid black; padding: 10px;">
            <tr>
                <td width="200">Jenis Produk</td>
                <td>: <?php echo strtoupper($data['kategori_produk']); ?></td>
            </tr>
            <tr>
                <td>Jumlah Pembiayaan</td>
                <td>: <strong>Rp <?php echo number_format($data['jumlah_pembiayaan'], 0, ',', '.'); ?></strong></td>
            </tr>
            <tr>
                <td>Jangka Waktu (Tenor)</td>
                <td>: <?php echo $data['tenor']; ?> Bulan</td>
            </tr>
            <tr>
                <td>Margin / Keuntungan Bank</td>
                <td>: <?php echo $data['margin_keuntungan']; ?>%</td>
            </tr>
            <tr>
                <td>Tanggal Jatuh Tempo</td>
                <td>: <?php echo tgl_indo($data['tanggal_jatuh_tempo']); ?></td>
            </tr>
            
            <?php if($data['kategori_produk'] == 'gadai' || $data['kategori_produk'] == 'cicil emas'): ?>
            <tr>
                <td colspan="2"><hr><strong>AGUNAN / JAMINAN:</strong></td>
            </tr>
            <tr>
                <td>Berat Emas</td>
                <td>: <?php echo $data['berat_emas']; ?> Gram</td>
            </tr>
            <tr>
                <td>Karat</td>
                <td>: <?php echo $data['karat_emas']; ?> Karat</td>
            </tr>
            <tr>
                <td>Lokasi Penyimpanan</td>
                <td>: <?php echo $data['lokasi_arsip_fisik']; ?></td>
            </tr>
            <?php endif; ?>
        </table>

        <p>Demikian Surat Perjanjian ini dibuat dan ditandatangani di Banjarmasin pada tanggal tersebut di atas, dalam rangkap 2 (dua) yang mempunyai kekuatan hukum yang sama.</p>
    </div>

    <div class="ttd-area">
        <div class="ttd-box">
            <p>PIHAK PERTAMA<br>(BANK BSI)</p>
            <br>
            <strong>( Pimpinan Cabang )</strong>
        </div>
        <div class="ttd-box">
            <p>PIHAK KEDUA<br>(NASABAH)</p>
            <br>
            <strong>( <?php echo strtoupper($data['nama_lengkap']); ?> )</strong>
        </div>
    </div>

</body>
</html>