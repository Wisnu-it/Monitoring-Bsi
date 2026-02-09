<?php 
include 'header.php'; 
include 'sidebar.php'; 
include '../config/koneksi.php'; 

$id_nasabah = $_SESSION['id_nasabah'];
$nama_user = $_SESSION['nama_lengkap'];
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="alert alert-primary border-0 shadow-sm py-4">
    <h4 class="fw-bold">Assalamu'alaikum, <?php echo $nama_user; ?>!</h4>
    <p class="mb-0">Selamat datang di layanan mandiri Bank Syariah Indonesia KCP Banjar Kertak Hanyar. Pantau investasi dan pembiayaan Anda dengan mudah dalam satu aplikasi.</p>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-gift me-2"></i>Penawaran Untuk Anda</h5>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">Terpopuler</span>
                        <h6 class="fw-bold">BSI Mitraguna Online</h6>
                        <p class="small text-muted">Solusi pembiayaan cepat tanpa agunan untuk kebutuhan gaya hidup atau modal kerja.</p>
                        <a href="#" class="btn btn-sm btn-primary w-100 mt-2">Ajukan Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <span class="badge bg-info text-dark mb-2">Investasi</span>
                        <h6 class="fw-bold">BSI Cicil Emas</h6>
                        <p class="small text-muted">Investasi aman dan berkah dengan cicilan ringan. Miliki emas batangan mulai dari 1 gram.</p>
                        <a href="#" class="btn btn-sm btn-info text-white w-100 mt-2">Cek Simulasi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <h5 class="fw-bold mb-3"><i class="fas fa-chart-line text-success me-2"></i>Info Harga Emas</h5>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <div class="list-group-item p-3 border-0">
                        <small class="text-muted">Kamis, 29 Jan 2026</small>
                        <h6 class="fw-bold mb-1">Harga Emas Antam Naik</h6>
                        <p class="small text-muted mb-0">Emas hari ini diperdagangkan di level Rp 1.150.000/gram...</p>
                    </div>
                    <div class="list-group-item p-3 border-0 bg-light">
                        <small class="text-muted">Senin, 26 Jan 2026</small>
                        <h6 class="fw-bold mb-1">Kenapa Harus Investasi Emas?</h6>
                        <p class="small text-muted mb-0">Emas menjadi aset lindung nilai terbaik di tengah fluktuasi ekonomi...</p>
                    </div>
                </div>
                <div class="p-3 text-center border-top">
                    <a href="#" class="small text-decoration-none fw-bold">Lihat Semua Berita</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>