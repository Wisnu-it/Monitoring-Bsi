<?php 
include 'header.php'; 
include 'sidebar.php'; 
include '../config/koneksi.php'; 

// ============================================
// LOGIKA NOTIFIKASI OTOMATIS (JATUH TEMPO)
// ============================================
$id_nasabah = $_SESSION['id_nasabah'];
$hari_ini   = date('Y-m-d');

// Cek semua pembiayaan milik nasabah
$cek_akad = mysqli_query($koneksi, "SELECT * FROM pembiayaan WHERE id_nasabah = '$id_nasabah'");

while($akad = mysqli_fetch_assoc($cek_akad)){
    $tgl_tempo = $akad['tanggal_jatuh_tempo'];
    
    // Hitung selisih hari
    $jatuh_tempo = new DateTime($tgl_tempo);
    $sekarang    = new DateTime($hari_ini);
    $selisih     = $sekarang->diff($jatuh_tempo);
    
    // Jika kurang dari 3 hari DAN belum lunas (Kolektibilitas != Lancar)
    if($selisih->days <= 3 && $selisih->invert == 0 && $akad['kolektibilitas'] != 'Lancar'){
        
        $judul_sistem = "Peringatan Jatuh Tempo";
        $isi_sistem   = "Assalamualaikum, pembayaran untuk akad ".$akad['no_akad']." akan jatuh tempo pada tanggal ".date('d-m-Y', strtotime($tgl_tempo)).". Mohon segera lakukan pembayaran.";
        
        // Cek apakah pesan serupa sudah dikirim hari ini?
        $cek_pesan = mysqli_query($koneksi, "SELECT * FROM pesan WHERE id_nasabah='$id_nasabah' AND judul='$judul_sistem' AND DATE(tanggal)='$hari_ini'");
        
        if(mysqli_num_rows($cek_pesan) == 0){
            // Kirim Pesan Otomatis
            mysqli_query($koneksi, "INSERT INTO pesan (id_nasabah, pengirim, judul, isi_pesan) VALUES ('$id_nasabah', 'Sistem Otomatis', '$judul_sistem', '$isi_sistem')");
        }
    }
}
// ============================================
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Ringkasan Pembiayaan Anda</h1>
</div>

<div class="alert alert-success shadow-sm">
    <i class="fas fa-bullhorn me-2"></i>
    Pastikan pembayaran angsuran dilakukan sebelum tanggal jatuh tempo setiap bulannya untuk menjaga kolektibilitas tetap <b>Lancar</b>.
</div>

<div class="row">
    <?php
    // Query ulang untuk tampilan dashboard
    $query = "SELECT * FROM pembiayaan WHERE id_nasabah = '$id_nasabah'";
    $result = mysqli_query($koneksi, $query);

    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) :
            
            // Hitung Sisa Hutang
            $id_pem = $row['id_pembiayaan'];
            $q_bayar = mysqli_query($koneksi, "SELECT SUM(jumlah_bayar) AS total FROM pembayaran WHERE id_pembiayaan = '$id_pem'");
            $d_bayar = mysqli_fetch_assoc($q_bayar);
            $sudah_bayar = $d_bayar['total'];
            $sisa_hutang = $row['jumlah_pembiayaan'] - $sudah_bayar;
            
            // Warna Badge Status
            $badge_color = (strtolower($row['kolektibilitas']) == 'lancar') ? 'success' : 'danger';
    ?>
    
    <div class="col-md-6 mb-4">
        <div class="card h-100 border-start border-4 border-<?php echo $badge_color; ?> shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title text-primary fw-bold mb-1"><?php echo strtoupper($row['kategori_produk']); ?></h5>
                        <small class="text-muted">No. Akad: <?php echo $row['no_akad']; ?></small>
                    </div>
                    <span class="badge bg-<?php echo $badge_color; ?>"><?php echo strtoupper($row['kolektibilitas']); ?></span>
                </div>
                
                <hr>
                
                <div class="row mt-3">
                    <div class="col-6">
                        <small class="text-muted d-block">Total Plafond</small>
                        <span class="fw-bold">Rp <?php echo number_format($row['jumlah_pembiayaan'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Jatuh Tempo Berikutnya</small>
                        <span class="fw-bold text-danger"><?php echo date('d-m-Y', strtotime($row['tanggal_jatuh_tempo'])); ?></span>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-6">
                        <small class="text-muted d-block">Sisa Hutang</small>
                        <span class="fw-bold text-primary">Rp <?php echo number_format($sisa_hutang, 0, ',', '.'); ?></span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Tenor</small>
                        <span class="fw-bold"><?php echo $row['tenor']; ?> Bulan</span>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <a href="detail.php?id=<?php echo $row['id_pembiayaan']; ?>" class="btn btn-outline-primary shadow-sm">
                        <i class="fas fa-search-dollar me-1"></i> Lihat Jadwal & Riwayat Cicilan
                    </a>
                </div>

            </div>
        </div>
    </div>

    <?php 
        endwhile; 
    } else {
        echo '<div class="col-12"><div class="alert alert-warning">Belum ada data pembiayaan aktif atas nama Anda.</div></div>';
    }
    ?>
</div>

<?php include 'footer.php'; ?>