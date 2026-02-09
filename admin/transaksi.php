<?php 
/**
 * SISTEM MONITORING PEMBIAYAAN - BANK SYARIAH INDONESIA (BSI)
 * Halaman: Transaksi Setoran Angsuran Nasabah
 * Programmer: Wisnu Setia Budi
 */

// Matikan error warning agar tampilan tetap bersih
error_reporting(0); 

include 'header.php'; 
include 'sidebar.php'; 
include '../config/koneksi.php';
?>

<nav aria-label="breadcrumb" class="mt-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Transaksi Setoran</li>
  </ol>
</nav>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-cash-register me-2 text-primary"></i>Transaksi Setoran Angsuran</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBayar">
            <i class="fas fa-plus-circle me-1"></i> Input Setoran Baru
        </button>
    </div>
</div>

<?php if(isset($_GET['pesan'])): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle me-1"></i> <strong>Berhasil!</strong> <?php echo $_GET['pesan']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-primary"><i class="fas fa-history me-2"></i>Riwayat Transaksi Terakhir</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="text-center">No</th>
                    <th>Tanggal Bayar</th>
                    <th>Nama Nasabah / Akad</th>
                    <th class="text-center">Angsuran Ke</th>
                    <th>Nominal Masuk</th>
                    <th>Keterangan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                /** * QUERY MENGGUNAKAN TABEL 'pembayaran' 
                 * Pastikan JOIN benar agar data tampil
                 */
                $query = "SELECT pembayaran.*, nasabah.nama_lengkap, pembiayaan.no_akad, pembiayaan.kategori_produk 
                          FROM pembayaran 
                          JOIN pembiayaan ON pembayaran.id_pembiayaan = pembiayaan.id_pembiayaan
                          JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah
                          ORDER BY id_pembayaran DESC LIMIT 50";
                
                $result = mysqli_query($koneksi, $query);
                $no = 1;
                
                if(mysqli_num_rows($result) == 0){
                    echo "<tr><td colspan='7' class='text-center py-4'>Belum ada data transaksi.</td></tr>";
                }

                while($row = mysqli_fetch_assoc($result)) :
                ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($row['tanggal_bayar'])); ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong><br>
                        <small class="text-muted"><?php echo $row['no_akad']; ?></small>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark rounded-pill">Bulan ke-<?php echo $row['angsuran_ke']; ?></span>
                    </td>
                    <td>
                        <span class="fw-bold text-success">Rp <?php echo number_format($row['jumlah_bayar'], 0, ',', '.'); ?></span>
                    </td>
                    <td><small><?php echo $row['keterangan']; ?></small></td>
                    <td class="text-center">
                        <a href="cetak_kwitansi.php?id=<?php echo $row['id_pembayaran']; ?>" 
                           target="_blank" 
                           class="btn btn-sm btn-outline-secondary" 
                           title="Cetak Kuitansi">
                           <i class="fas fa-print"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalBayar" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-money-bill-wave me-2"></i>Input Setoran Angsuran</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_bayar.php" method="POST">
          <div class="modal-body p-4">
            <div class="mb-4">
                <label class="form-label fw-bold">Cari Data Akad Nasabah</label>
                <select name="id_pembiayaan" class="form-select border-primary" required>
                    <option value="">-- Pilih Nasabah / No Akad --</option>
                    <?php
                    $q_akad = mysqli_query($koneksi, "SELECT pembiayaan.id_pembiayaan, pembiayaan.no_akad, nasabah.nama_lengkap 
                                                      FROM pembiayaan 
                                                      JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah 
                                                      ORDER BY nasabah.nama_lengkap ASC");
                    while($akad = mysqli_fetch_assoc($q_akad)){
                        echo "<option value='".$akad['id_pembiayaan']."'>".$akad['nama_lengkap']." - ".$akad['no_akad']."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tanggal Bayar</label>
                    <input type="date" name="tgl_bayar" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Angsuran Ke-</label>
                    <input type="number" name="angsuran_ke" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold text-success">Nominal Pembayaran (Rp)</label>
                <input type="number" name="jumlah" class="form-control border-success" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Keterangan Tambahan</label>
                <textarea name="ket" class="form-control" rows="2"></textarea>
            </div>
          </div>
          <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
            <button type="submit" name="simpan_bayar" class="btn btn-primary px-4 fw-bold">Simpan Transaksi</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>