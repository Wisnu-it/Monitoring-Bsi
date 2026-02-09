<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
// Tangkap ID Pembiayaan dari URL
$id_pembiayaan = $_GET['id'];
$id_nasabah_login = $_SESSION['id_nasabah'];

// 1. QUERY DATA PEMBIAYAAN UTAMA
$query = "SELECT * FROM pembiayaan 
          WHERE id_pembiayaan = '$id_pembiayaan' 
          AND id_nasabah = '$id_nasabah_login'";

$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(mysqli_num_rows($result) == 0){
    echo "<script>alert('Data tidak ditemukan atau Anda tidak memiliki akses!'); window.location='ringkasan.php';</script>";
    exit;
}

// 2. AMBIL SEMUA DATA PEMBAYARAN KE DALAM ARRAY UNTUK LOOKUP
$list_pembayaran = [];
$q_pay = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE id_pembiayaan = '$id_pembiayaan'");
while($p = mysqli_fetch_assoc($q_pay)){
    $list_pembayaran[$p['angsuran_ke']] = $p;
}

// 3. HITUNG RINGKASAN DATA
$q_total = mysqli_query($koneksi, "SELECT SUM(jumlah_bayar) AS total FROM pembayaran WHERE id_pembiayaan = '$id_pembiayaan'");
$d_total = mysqli_fetch_assoc($q_total);
$total_bayar = $d_total['total'];
$plafond = $data['jumlah_pembiayaan'];
$sisa_hutang = $plafond - $total_bayar;
$persen_lunas = ($plafond > 0) ? ($total_bayar / $plafond) * 100 : 0;
?>

<nav aria-label="breadcrumb" class="mt-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="ringkasan.php" class="text-decoration-none">Ringkasan</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail Angsuran</li>
  </ol>
</nav>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary"><i class="fas fa-file-contract me-2"></i>Informasi Akad</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block">Nomor Akad</small>
                    <span class="fw-bold fs-5"><?php echo $data['no_akad']; ?></span>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Jenis Produk</small>
                    <span class="badge bg-info text-dark"><?php echo strtoupper($data['kategori_produk']); ?></span>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">Tenor</small>
                    <strong><?php echo $data['tenor']; ?> Bulan</strong>
                </div>
                
                <?php if($data['kategori_produk'] == 'gadai' || $data['kategori_produk'] == 'cicil emas'): ?>
                <div class="alert alert-warning mt-3">
                    <small class="fw-bold d-block"><i class="fas fa-gem me-1"></i> Agunan Emas:</small>
                    Berat: <?php echo $data['berat_emas']; ?>g | Karat: <?php echo $data['karat_emas']; ?>K
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h6 class="text-muted mb-3">Progress Pelunasan</h6>
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" 
                         style="width: <?php echo $persen_lunas; ?>%">
                         <?php echo number_format($persen_lunas, 1); ?>%
                    </div>
                </div>
                <div class="row text-center mt-4">
                    <div class="col-4 border-end"><small class="text-muted d-block">Total Pinjaman</small><strong>Rp <?php echo number_format($plafond, 0, ',', '.'); ?></strong></div>
                    <div class="col-4 border-end"><small class="text-muted d-block">Sudah Dibayar</small><strong class="text-success">Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></strong></div>
                    <div class="col-4"><small class="text-muted d-block">Sisa Hutang</small><strong class="text-danger">Rp <?php echo number_format($sisa_hutang, 0, ',', '.'); ?></strong></div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-primary"><i class="fas fa-calendar-alt me-2"></i>Jadwal Angsuran Bulanan</h6>
                <a href="cetak_riwayat.php?id=<?php echo $id_pembiayaan; ?>" target="_blank" class="btn btn-sm btn-outline-success">
                    <i class="fas fa-print me-1"></i> Cetak Riwayat
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Bulan</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Tgl Bayar</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Logika iterasi jadwal berdasarkan tenor
                        $tgl_mulai = new DateTime($data['tanggal_mulai']);
                        $tenor = $data['tenor'];

                        for ($i = 1; $i <= $tenor; $i++) {
                            // Hitung estimasi tgl jatuh tempo tiap bulan
                            $target_tempo = clone $tgl_mulai;
                            $target_tempo->modify("+$i month");
                            
                            $lunas = isset($list_pembayaran[$i]);
                        ?>
                        <tr class="text-center">
                            <td><?php echo $i; ?></td>
                            <td><?php echo $target_tempo->format('d/m/Y'); ?></td>
                            <td>
                                <?php if($lunas): ?>
                                    <span class="badge bg-success rounded-pill px-3">Lunas</span>
                                <?php else: ?>
                                    <span class="badge bg-danger rounded-pill px-3">Belum Lunas</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $lunas ? date('d/m/Y', strtotime($list_pembayaran[$i]['tanggal_bayar'])) : '-'; ?></td>
                            <td class="text-end">
                                <?php echo $lunas ? 'Rp '.number_format($list_pembayaran[$i]['jumlah_bayar'], 0, ',', '.') : '-'; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>