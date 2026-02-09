<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<nav aria-label="breadcrumb" class="mt-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Monitoring & Follow Up</li>
  </ol>
</nav>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Monitoring & Follow Up</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="cetak_macet.php" target="_blank" class="btn btn-sm btn-danger me-2">
            <i class="fas fa-file-pdf me-1"></i> Laporan NPF (Macet)
        </a>
        <a href="cetak_followup.php" target="_blank" class="btn btn-sm btn-info text-white">
            <i class="fas fa-history me-1"></i> Laporan Riwayat Follow Up
        </a>
    </div>
</div>

<?php if(isset($_GET['pesan'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Info:</strong> <?php echo $_GET['pesan']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card mb-4 border-danger">
    <div class="card-body text-danger">
        <i class="fas fa-exclamation-circle me-2"></i>
        <strong>Perhatian:</strong> Halaman ini hanya menampilkan nasabah dengan kolektibilitas 
        <b>Kurang Lancar, Diragukan,</b> dan <b>Macet</b>.
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Nasabah</th>
                <th>Status Saat Ini</th>
                <th>Tagihan</th>
                <th width="40%">Riwayat Follow Up (Scroll)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include '../config/koneksi.php';
            
            // Query Utama: Ambil nasabah macet
            $query = "SELECT pembiayaan.*, nasabah.nama_lengkap, nasabah.no_hp, nasabah.cif 
                      FROM pembiayaan 
                      JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah 
                      WHERE kolektibilitas != 'Lancar' 
                      ORDER BY kolektibilitas DESC"; 
            
            $result = mysqli_query($koneksi, $query);
            
            if(mysqli_num_rows($result) == 0){
                echo "<tr><td colspan='5' class='text-center py-4'>Alhamdulillah, tidak ada nasabah yang menunggak saat ini.</td></tr>";
            }

            while($row = mysqli_fetch_assoc($result)) :
                $tagihan_formatted = "Rp " . number_format($row['jumlah_pembiayaan'], 0, ',', '.');
            ?>
            <tr>
                <td>
                    <strong><?php echo $row['nama_lengkap']; ?></strong><br>
                    <small class="text-muted">Akad: <?php echo $row['no_akad']; ?></small>
                </td>
                <td>
                    <span class="badge bg-danger"><?php echo $row['kolektibilitas']; ?></span><br>
                    <small class="text-muted">Tempo: <?php echo date('d-m-Y', strtotime($row['tanggal_jatuh_tempo'])); ?></small>
                </td>
                <td>
                    <?php echo $tagihan_formatted; ?>
                </td>
                
                <td style="font-size: 0.85rem;">
                    <div style="max-height: 200px; overflow-y: auto; padding-right: 5px;">
                        <?php 
                        // --- LOGIKA: LOOPING SEMUA HISTORY ---
                        $id_pem = $row['id_pembiayaan'];
                        
                        // PERBAIKAN: Menggunakan 'tanggal_dihubungi' (sesuai database Anda)
                        $q_hist = mysqli_query($koneksi, "SELECT follow_up.*, pegawai.nama_lengkap AS nama_petugas 
                                                          FROM follow_up 
                                                          LEFT JOIN pegawai ON follow_up.id_pegawai = pegawai.id_pegawai
                                                          WHERE id_pembiayaan = '$id_pem' 
                                                          ORDER BY tanggal_dihubungi DESC"); 
                        
                        if(mysqli_num_rows($q_hist) > 0) {
                            while($hist = mysqli_fetch_assoc($q_hist)) {
                        ?>
                                <div class="alert alert-light border mb-2 p-2 shadow-sm">
                                    <div class="d-flex justify-content-between">
                                        <span>
                                            <i class="fas fa-clock text-primary me-1"></i> 
                                            <b><?php echo date('d/m/y H:i', strtotime($hist['tanggal_dihubungi'])); ?></b>
                                        </span>
                                        <span class="badge bg-secondary"><?php echo $hist['metode_hubungi']; ?></span>
                                    </div>
                                    
                                    <small class="text-muted d-block mb-1">Oleh: <?php echo !empty($hist['nama_petugas']) ? $hist['nama_petugas'] : 'Admin'; ?></small>
                                    
                                    <div class="bg-white p-1 border rounded text-dark fst-italic mb-1">
                                        "<?php echo $hist['hasil_respon']; ?>"
                                    </div>
                                    
                                    <?php if(!empty($hist['janji_bayar']) && $hist['janji_bayar'] != '0000-00-00'): ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-calendar-check me-1"></i> Janji: <?php echo date('d-m-Y', strtotime($hist['janji_bayar'])); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                        <?php 
                            } 
                        } else {
                            echo '<span class="text-muted small">Belum ada riwayat follow up.</span>';
                        }
                        ?>
                    </div>
                </td>

                <td>
                    <div class="d-grid gap-1">
                        <a href="proses_wa.php?id=<?php echo $row['id_pembiayaan']; ?>&hp=<?php echo $row['no_hp']; ?>&nama=<?php echo urlencode($row['nama_lengkap']); ?>&akad=<?php echo $row['no_akad']; ?>" 
                           target="_blank" 
                           class="btn btn-sm btn-success text-start" 
                           title="Chat WhatsApp">
                            <i class="fab fa-whatsapp me-2"></i> Chat WA
                        </a>
                        
                        <button type="button" class="btn btn-sm btn-secondary text-start" 
                                data-bs-toggle="modal" data-bs-target="#modalPesan"
                                onclick="isiPesan('<?php echo $row['id_nasabah']; ?>', '<?php echo $row['nama_lengkap']; ?>')">
                            <i class="fas fa-envelope me-2"></i> Kirim Pesan
                        </button>

                        <button type="button" class="btn btn-sm btn-warning text-white text-start" 
                                data-bs-toggle="modal" data-bs-target="#modalVisit"
                                onclick="isiVisit('<?php echo $row['id_nasabah']; ?>', '<?php echo $row['nama_lengkap']; ?>')">
                            <i class="fas fa-car-side me-2"></i> Jadwal Visit
                        </button>

                        <a href="cetak_sp.php?id=<?php echo $row['id_pembiayaan']; ?>" target="_blank" class="btn btn-sm btn-danger text-start">
                            <i class="fas fa-file-contract me-2"></i> Cetak SP
                        </a>

                        <button type="button" class="btn btn-sm btn-primary text-start" 
                                data-bs-toggle="modal" data-bs-target="#modalFollowUp"
                                onclick="isiModal('<?php echo $row['id_pembiayaan']; ?>', '<?php echo $row['nama_lengkap']; ?>')">
                            <i class="fas fa-edit me-2"></i> Catat Hasil
                        </button>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalVisit" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title"><i class="fas fa-car-side me-2"></i>Jadwalkan Kunjungan Resmi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_jadwal_visit.php" method="POST">
          <div class="modal-body">
            <input type="hidden" name="id_nasabah" id="visit_id_nasabah">
            <div class="alert alert-warning small">
                <i class="fas fa-info-circle"></i> Sistem akan mengirimkan <b>Surat Pemberitahuan Resmi</b> ke Kotak Masuk Nasabah.
            </div>
            <div class="mb-3">
                <label>Nasabah:</label>
                <input type="text" id="visit_nama_nasabah" class="form-control" readonly style="background-color: #eee;">
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label>Rencana Tanggal</label>
                    <input type="date" name="tgl_visit" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-6 mb-3">
                    <label>Jam Kunjungan</label>
                    <input type="time" name="jam_visit" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Petugas yang Berkunjung</label>
                <input type="text" name="nama_petugas" class="form-control" value="<?php echo $_SESSION['nama']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Tujuan Kunjungan</label>
                <textarea name="tujuan" class="form-control" rows="2" readonly>Silaturahmi dan konfirmasi penyelesaian kewajiban pembiayaan.</textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="kirim_visit" class="btn btn-warning text-white">Kirim Pemberitahuan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalPesan" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-secondary text-white">
        <h5 class="modal-title"><i class="fas fa-paper-plane me-2"></i>Kirim Pesan Inbox</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_kirim_pesan.php" method="POST">
          <div class="modal-body">
            <input type="hidden" name="id_nasabah" id="msg_id_nasabah">
            <div class="mb-3">
                <label>Kepada:</label>
                <input type="text" id="msg_nama_nasabah" class="form-control" readonly style="background-color: #eee;">
            </div>
            <div class="mb-3">
                <label>Judul Pesan</label>
                <input type="text" name="judul" class="form-control" placeholder="Peringatan / Info" required>
            </div>
            <div class="mb-3">
                <label>Isi Pesan</label>
                <textarea name="isi" class="form-control" rows="4" required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="kirim_pesan" class="btn btn-secondary">Kirim</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalFollowUp" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Catat Hasil Penagihan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_followup.php" method="POST">
          <div class="modal-body">
            <input type="hidden" name="id_pembiayaan" id="modal_id_pembiayaan">
            <div class="mb-3">
                <label>Nasabah:</label>
                <input type="text" id="modal_nama_nasabah" class="form-control" readonly style="background-color: #eee;">
            </div>
            <div class="mb-3">
                <label>Metode Follow Up</label>
                <select name="metode" class="form-select" required>
                    <option value="WhatsApp">Chat WhatsApp</option>
                    <option value="Telepon">Telepon</option>
                    <option value="Kunjungan">Kunjungan Langsung</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Respon Nasabah / Hasil</label>
                <textarea name="hasil" class="form-control" rows="3" required placeholder="Contoh: Nasabah berjanji bayar besok"></textarea>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label>Janji Bayar Tgl <span class="text-danger">*</span></label>
                    <input type="date" name="janji_bayar" class="form-control" required>
                </div>
                <div class="col-6 mb-3">
                    <label>Status Janji</label>
                    <select name="status_janji" class="form-select">
                        <option value="Menunggu">Menunggu</option>
                        <option value="Ditepati">Ditepati</option>
                        <option value="Ingkar">Ingkar</option>
                    </select>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="simpan_followup" class="btn btn-primary">Simpan Laporan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
function isiModal(id, nama) {
    document.getElementById('modal_id_pembiayaan').value = id;
    document.getElementById('modal_nama_nasabah').value = nama;
}
function isiPesan(id, nama) {
    document.getElementById('msg_id_nasabah').value = id;
    document.getElementById('msg_nama_nasabah').value = nama;
}
function isiVisit(id, nama) {
    document.getElementById('visit_id_nasabah').value = id;
    document.getElementById('visit_nama_nasabah').value = nama;
}
</script>

<?php include 'footer.php'; ?>