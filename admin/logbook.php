<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<?php include '../config/koneksi.php'; ?>

<nav aria-label="breadcrumb" class="mt-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Logbook Harian</li>
  </ol>
</nav>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Logbook Kegiatan Harian</h1>
    
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="cetak_logbook.php" target="_blank" class="btn btn-sm btn-success me-2">
            <i class="fas fa-print me-1"></i> Cetak Laporan
        </a>

        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalLogbook">
            <i class="fas fa-plus me-1"></i> Catat Kegiatan Baru
        </button>
    </div>
</div>

<?php if(isset($_GET['pesan'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Info:</strong> <?php echo $_GET['pesan']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body bg-light border-start border-4 border-info">
        <small class="text-muted">
            <i class="fas fa-info-circle text-info"></i> 
            Logbook ini berfungsi sebagai bukti kinerja harian Anda. Data yang diinput akan otomatis berstatus <b>Disetujui</b>.
        </small>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th width="15%">Tanggal</th>
                <th width="15%">Waktu</th>
                <th>Uraian Kegiatan</th>
                <th>Output / Hasil</th>
                <th>Status</th>
                <th width="5%">Aksi</th> </tr>
        </thead>
        <tbody>
            <?php
            // Ambil ID Pegawai yang sedang login
            $id_saya = $_SESSION['id_pegawai'];

            // Query: Tampilkan logbook milik user ini
            $query = "SELECT * FROM logbook_harian 
                      WHERE id_pegawai = '$id_saya' 
                      ORDER BY tanggal DESC, waktu_mulai DESC";
            
            $result = mysqli_query($koneksi, $query);
            $no = 1;

            if(mysqli_num_rows($result) == 0){
                echo "<tr><td colspan='7' class='text-center text-muted py-4'>Belum ada catatan kegiatan. Silakan isi kegiatan hari ini!</td></tr>";
            }

            while($row = mysqli_fetch_assoc($result)) :
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>
                    <strong><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></strong>
                </td>
                <td>
                    <span class="badge bg-secondary">
                        <?php echo date('H:i', strtotime($row['waktu_mulai'])); ?> - 
                        <?php echo date('H:i', strtotime($row['waktu_selesai'])); ?>
                    </span>
                </td>
                <td><?php echo nl2br($row['aktivitas']); ?></td>
                <td><?php echo $row['output_hasil']; ?></td>
                <td>
                    <span class="badge bg-success">
                        <i class="fas fa-check-circle me-1"></i> Disetujui
                    </span>
                </td>
                <td>
                    <a href="proses_logbook.php?hapus=<?php echo $row['id_logbook']; ?>" 
                       class="btn btn-sm btn-danger" 
                       onclick="return confirm('Yakin ingin menghapus kegiatan ini?')" 
                       title="Hapus">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalLogbook" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Input Kegiatan Harian</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_logbook.php" method="POST">
          <div class="modal-body">
            
            <div class="mb-3">
                <label class="form-label">Tanggal Kegiatan</label>
                <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Waktu Mulai</label>
                    <input type="time" name="waktu_mulai" class="form-control" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Waktu Selesai</label>
                    <input type="time" name="waktu_selesai" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Uraian Aktivitas</label>
                <textarea name="aktivitas" class="form-control" rows="3" required placeholder="Contoh: Melakukan follow up 5 nasabah macet via WhatsApp..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Output / Hasil</label>
                <input type="text" name="output" class="form-control" required placeholder="Contoh: 3 Nasabah respon janji bayar">
            </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" name="simpan_logbook" class="btn btn-primary">Simpan & Setujui</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>