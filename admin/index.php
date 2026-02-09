<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php 
// 1. DATA KARTU ATAS
$q_total_nasabah = mysqli_query($koneksi, "SELECT COUNT(id_nasabah) AS total FROM nasabah");
$total_nasabah = mysqli_fetch_assoc($q_total_nasabah)['total'];

$q_macet = mysqli_query($koneksi, "SELECT COUNT(id_pembiayaan) AS total FROM pembiayaan WHERE kolektibilitas != 'Lancar'");
$total_macet = mysqli_fetch_assoc($q_macet)['total'];

$today = date('Y-m-d');
$q_janji = mysqli_query($koneksi, "SELECT COUNT(id_followup) AS total FROM follow_up WHERE janji_bayar = '$today' AND status_janji = 'Menunggu'");
$total_janji_bayar = mysqli_fetch_assoc($q_janji)['total'];

$q_pembiayaan = mysqli_query($koneksi, "SELECT COUNT(id_pembiayaan) AS total FROM pembiayaan");
$total_pembiayaan = mysqli_fetch_assoc($q_pembiayaan)['total'];

// 2. DATA UNTUK GRAFIK DONAT (Lancar vs Macet)
// Hitung yang lancar
$total_lancar = $total_pembiayaan - $total_macet;

// 3. DATA UNTUK GRAFIK BATANG (Hasil Follow Up)
$q_respon = mysqli_query($koneksi, "SELECT status_janji, COUNT(*) as jumlah FROM follow_up GROUP BY status_janji");
$data_respon = [];
while($r = mysqli_fetch_assoc($q_respon)){
    $data_respon[$r['status_janji']] = $r['jumlah'];
}
// Ambil datanya (default 0 jika kosong)
$janji_menunggu = isset($data_respon['Menunggu']) ? $data_respon['Menunggu'] : 0;
$janji_ditepati = isset($data_respon['Ditepati']) ? $data_respon['Ditepati'] : 0;
$janji_ingkar   = isset($data_respon['Ingkar']) ? $data_respon['Ingkar'] : 0;
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Overview</h1>
</div>

<div class="alert alert-success mt-3 shadow-sm" role="alert">
    Selamat Datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong>. Ini adalah sistem manajemen kolektibilitas untuk BSI KCP Banjar Kertak Hanyar.
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-users me-2"></i>Total Nasabah</h5>
                <h1 class="display-4 fw-bold"><?php echo $total_nasabah; ?></h1>
                <p class="card-text small">Data Nasabah Terdaftar</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-danger h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-exclamation-triangle me-2"></i>Nasabah Macet</h5>
                <h1 class="display-4 fw-bold"><?php echo $total_macet; ?></h1>
                <p class="card-text small">Perlu Follow Up Segera. <a href="monitoring.php" class="text-white fw-bold text-decoration-underline">Lihat Data</a></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-dark bg-warning h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-calendar-day me-2"></i>Janji Bayar Hari Ini</h5>
                <h1 class="display-4 fw-bold"><?php echo $total_janji_bayar; ?></h1>
                <p class="card-text small">Status Menunggu. <a href="monitoring.php" class="text-dark fw-bold text-decoration-underline">Cek Sekarang</a></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-file-contract me-2"></i>Total Pembiayaan</h5>
                <h1 class="display-4 fw-bold"><?php echo $total_pembiayaan; ?></h1>
                <p class="card-text small">Akad Aktif di Database</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h6 class="m-0 fw-bold text-primary"><i class="fas fa-chart-pie me-2"></i>Komposisi Kolektibilitas</h6>
            </div>
            <div class="card-body">
                <canvas id="chartKolek" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h6 class="m-0 fw-bold text-primary"><i class="fas fa-chart-bar me-2"></i>Statistik Hasil Penagihan</h6>
            </div>
            <div class="card-body">
                <canvas id="chartRespon" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // --- GRAFIK 1: DONAT (LANCAR VS MACET) ---
    const ctx1 = document.getElementById('chartKolek');
    new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: ['Lancar (Aman)', 'Bermasalah (Macet/Kurang Lancar)'],
            datasets: [{
                data: [<?php echo $total_lancar; ?>, <?php echo $total_macet; ?>],
                backgroundColor: [
                    '#00A39D', // Hijau BSI (Lancar)
                    '#DC3545'  // Merah (Macet)
                ],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // --- GRAFIK 2: BAR (HASIL FOLLOW UP) ---
    const ctx2 = document.getElementById('chartRespon');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['Menunggu Janji', 'Ditepati (Bayar)', 'Ingkar Janji'],
            datasets: [{
                label: 'Jumlah Nasabah',
                data: [<?php echo $janji_menunggu; ?>, <?php echo $janji_ditepati; ?>, <?php echo $janji_ingkar; ?>],
                backgroundColor: [
                    '#FFC107', // Kuning
                    '#198754', // Hijau
                    '#DC3545'  // Merah
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true }
            },
            plugins: {
                legend: { display: false } // Sembunyikan legend label atas
            }
        }
    });
</script>