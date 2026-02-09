<?php 
/**
 * SISTEM MONITORING PEMBIAYAAN - BANK SYARIAH INDONESIA (BSI)
 * KCP BANJAR KERTAK HANYAR
 * ------------------------------------------------------------
 * Halaman: Arsip Gadai & Cicil Emas (Manajemen Agunan Fisik)
 * Deskripsi: Digunakan oleh Admin Collection untuk memantau fisik emas, 
 * mencetak akad, dan mengelola inventaris brankas/lemari.
 * Programmer: Wisnu Setia Budi
 */

// Proteksi Interface: Mematikan warning sistem agar UI tetap elegan saat demo/sidang
error_reporting(0); 

include 'header.php'; 
include 'sidebar.php'; 
include '../config/koneksi.php';

// Menangkap notifikasi feedback dari file proses_pembiayaan.php
$pesan_notifikasi = isset($_GET['pesan']) ? $_GET['pesan'] : "";
?>

<style>
    /* DESAIN TABEL INVENTARIS GADAI PREMIUM */
    .tabel-gadai-bsi {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        font-size: 14px;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        margin-bottom: 40px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08); /* Efek bayangan agar terlihat modern */
    }

    /* Styling Header Tabel dengan Warna Korporat BSI (Dark Grey/Charcoal) */
    .tabel-gadai-bsi thead {
        background-color: #343a40; 
        color: #ffffff;
    }

    .tabel-gadai-bsi th {
        padding: 18px 15px;
        text-align: center;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.8px;
        border: 1px solid #454d55;
    }

    .tabel-gadai-bsi td {
        padding: 14px 15px;
        border-bottom: 1px solid #f1f1f1;
        vertical-align: middle;
        color: #333;
    }

    /* Animasi Transisi saat Kursor Menyorot Baris Tabel */
    .tabel-gadai-bsi tbody tr:hover {
        background-color: #f8f9fa;
        transition: all 0.3s ease-in-out;
    }
    
    /* STANDARISASI TOMBOL AKSI MANAJERIAL */
    .btn-manajerial {
        padding: 7px 14px;
        border-radius: 6px;
        text-decoration: none;
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-block;
        margin-right: 4px;
        transition: transform 0.2s;
    }
    .btn-manajerial:active { transform: scale(0.95); }
    
    /* Skema Warna Aksi */
    .bg-cetak  { background-color: #17a2b8; } /* Cyan - Identik dengan dokumen */
    .bg-edit   { background-color: #ffc107; color: #212529; } /* Gold - Identik dengan edit */
    .bg-hapus  { background-color: #dc3545; } /* Red - Identik dengan peringatan */
    .bg-tambah { background-color: #00a896; } /* BSI Green - Identik dengan input baru */
    
    /* LABEL BADGE UNTUK KATEGORI EMAS */
    .badge-agunan {
        padding: 6px 12px;
        border-radius: 25px;
        font-weight: bold;
        font-size: 10px;
        text-transform: uppercase;
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
        display: inline-block;
    }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-gem me-2" style="color: #ffc107;"></i>Arsip Gadai & Cicil Emas</h1>
    
    <div class="btn-toolbar mb-2 mb-md-0">
        <button type="button" class="btn btn-primary btn-sm me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahGadai">
            <i class="fas fa-plus-circle me-1"></i> Registrasi Akad Baru
        </button>
        
        <a href="cetak_gadai.php" target="_blank" class="btn btn-success btn-sm shadow-sm">
            <i class="fas fa-file-excel me-1"></i> Cetak Laporan Arsip
        </a>
    </div>
</div>

<?php if(!empty($pesan_notifikasi)): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-double me-2"></i> <strong>Sistem Berhasil:</strong> <?php echo $pesan_notifikasi; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="tabel-gadai-bsi">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Data Nasabah & CIF</th>
                <th width="15%">Jenis Produk & No. Akad</th>
                <th width="20%">Spesifikasi Agunan (Fisik)</th>
                <th width="20%">Lokasi Penyimpanan (Gudang)</th>
                <th width="20%">Aksi Manajerial</th>
            </tr>
        </thead>
        <tbody>
            <?php
            /**
             * LOGIKA QUERY SQL:
             * Melakukan JOIN antara tabel 'pembiayaan' dan 'nasabah'
             * Filter Khusus: Hanya menampilkan produk yang mengandung unsur 'Gadai' atau 'Cicil Emas'
             */
            $sql_arsip_emas = "SELECT pembiayaan.*, nasabah.nama_lengkap, nasabah.cif 
                                FROM pembiayaan 
                                JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah 
                                WHERE kategori_produk IN ('gadai', 'cicil emas', 'Gadai', 'Cicil Emas')
                                ORDER BY lokasi_arsip_fisik ASC";
            
            $query_eksekusi = mysqli_query($koneksi, $sql_arsip_emas);
            $urut = 1;
            
            // Validasi: Menampilkan baris kosong jika data di database nihil
            if(mysqli_num_rows($query_eksekusi) == 0){
                echo "<tr><td colspan='6' class='text-center text-muted py-5 fw-bold'>Tidak ada data agunan emas yang tersimpan di sistem.</td></tr>";
            }

            while($row_data = mysqli_fetch_assoc($query_eksekusi)) :
                // Sanitasi data output untuk mencegah serangan Cross-Site Scripting (XSS)
                $nama_nasabah = htmlspecialchars($row_data['nama_lengkap'], ENT_QUOTES);
                $no_akad_val  = htmlspecialchars($row_data['no_akad'], ENT_QUOTES);
                $posisi_fisik = htmlspecialchars($row_data['lokasi_arsip_fisik'], ENT_QUOTES); 
                
                // Indikator Visual untuk Lokasi yang Belum Ditentukan
                $label_lokasi = !empty($posisi_fisik) ? $posisi_fisik : '<span class="text-danger fw-bold"><i class="fas fa-exclamation-circle"></i> BELUM DIARSIP</span>';
            ?>
            <tr>
                <td class="text-center font-monospace"><?php echo $urut++; ?></td>
                <td>
                    <strong class="text-dark"><?php echo $nama_nasabah; ?></strong><br>
                    <span class="text-secondary small">CIF: <?php echo $row_data['cif']; ?></span>
                </td>
                <td class="text-center">
                    <span class="badge-agunan"><?php echo $row_data['kategori_produk']; ?></span><br>
                    <small class="fw-bold text-muted"><?php echo $no_akad_val; ?></small>
                </td>
                <td>
                    <div style="line-height: 1.7;">
                        <i class="fas fa-weight-hanging text-muted me-2"></i> <b><?php echo $row_data['berat_emas']; ?> Gram</b><br>
                        <i class="fas fa-microchip text-muted me-2"></i> Kadar: <?php echo $row_data['karat_emas']; ?> Karat
                    </div>
                </td>
                <td>
                    <i class="fas fa-vault text-primary me-2"></i> 
                    <?php echo $label_lokasi; ?>
                </td>
                <td class="text-center">
                    <a href="cetak_surat.php?id=<?php echo $row_data['id_pembiayaan']; ?>" 
                       target="_blank" class="btn-manajerial bg-cetak" title="Lihat Akad">
                       <i class="fas fa-file-contract"></i>
                    </a>

                    <button type="button" class="btn-manajerial bg-edit" 
                            data-bs-toggle="modal" data-bs-target="#modalEditGadai"
                            data-id="<?php echo $row_data['id_pembiayaan']; ?>"
                            data-akad="<?php echo $no_akad_val; ?>"
                            data-berat="<?php echo $row_data['berat_emas']; ?>"
                            data-karat="<?php echo $row_data['karat_emas']; ?>"
                            data-lokasi="<?php echo $posisi_fisik; ?>"
                            data-jumlah="<?php echo $row_data['jumlah_pembiayaan']; ?>"
                            onclick="tampungDataGadai(this)" title="Edit Detail Agunan">
                        <i class="fas fa-edit"></i>
                    </button>

                    <a href="proses_pembiayaan.php?hapus_gadai=<?php echo $row_data['id_pembiayaan']; ?>" 
                       class="btn-manajerial bg-hapus" 
                       onclick="return confirm('PERINGATAN: Apakah Anda yakin ingin menghapus data arsip gadai atas nama <?php echo $nama_nasabah; ?>?')" 
                       title="Hapus Arsip">
                       <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalTambahGadai" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Registrasi Akad Baru (Gadai/Cicil Emas)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_pembiayaan.php" method="POST">
        <div class="modal-body p-4">
            <div class="row">
                <div class="col-md-6 border-end">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Nasabah (CIF)</label>
                        <select name="id_nasabah" class="form-select border-primary" required>
                            <option value="">-- Cari Nama Nasabah --</option>
                            <?php 
                            $q_nasabah = mysqli_query($koneksi, "SELECT id_nasabah, nama_lengkap, cif FROM nasabah ORDER BY nama_lengkap ASC");
                            while($n = mysqli_fetch_assoc($q_nasabah)) {
                                echo "<option value='".$n['id_nasabah']."'>".$n['nama_lengkap']." (".$n['cif'].")</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nomor Akad</label>
                        <input type="text" name="no_akad" class="form-control" required placeholder="Contoh: GAD-001/2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori Produk</label>
                        <select name="kategori_produk" class="form-select" required>
                            <option value="Gadai Emas">Gadai Emas (Rahn)</option>
                            <option value="Cicil Emas">Cicil Emas</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-success">Nominal Pencairan (Rp)</label>
                        <input type="number" name="jumlah" class="form-control fw-bold text-success" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Berat (Gram)</label>
                            <input type="number" step="0.01" name="berat" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Karat</label>
                            <input type="number" name="karat" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Lokasi Simpan Fisik</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lemari G-1 / Brankas A-2">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3"><label class="form-label fw-bold">Tgl Akad</label><input type="date" name="tgl_mulai" class="form-control" required></div>
                        <div class="col-6 mb-3"><label class="form-label fw-bold text-danger">Jatuh Tempo</label><input type="date" name="tgl_tempo" class="form-control" required></div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3"><label class="form-label fw-bold">Tenor (Bulan)</label><input type="number" name="tenor" class="form-control" required></div>
                        <div class="col-6 mb-3"><label class="form-label fw-bold">Margin / Ijarah (%)</label><input type="number" step="0.01" name="margin_keuntungan" class="form-control" value="0"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer bg-light">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
            <button type="submit" name="simpan" class="btn btn-primary fw-bold shadow-sm">Simpan Akad Ke Database</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEditGadai" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-warning">
        <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit me-2"></i>Update Data Agunan Emas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_pembiayaan.php" method="POST">
          <div class="modal-body">
              <input type="hidden" name="id_pembiayaan" id="input_edit_id">
              <div class="mb-3">
                  <label class="fw-bold">No Akad Perjanjian</label>
                  <input type="text" name="no_akad" id="input_edit_akad" class="form-control bg-light" required>
              </div>
              <div class="mb-3">
                  <label class="fw-bold">Pembaruan Nominal (Rp)</label>
                  <input type="number" name="jumlah" id="input_edit_jumlah" class="form-control" required>
              </div>
              <div class="row">
                  <div class="col-6 mb-3">
                      <label class="fw-bold">Berat (Gram)</label>
                      <input type="number" step="0.01" name="berat" id="input_edit_berat" class="form-control" required>
                  </div>
                  <div class="col-6 mb-3">
                      <label class="fw-bold">Kadar Karat</label>
                      <input type="number" name="karat" id="input_edit_karat" class="form-control" required>
                  </div>
              </div>
              <div class="mb-3">
                  <label class="fw-bold text-primary">Lokasi Simpan Fisik Baru</label>
                  <input type="text" name="lokasi_arsip_fisik" id="input_edit_lokasi" class="form-control border-primary" placeholder="Contoh: Lemari G-1">
              </div>
          </div>
          <div class="modal-footer">
              <button type="submit" name="update_gadai" class="btn btn-warning fw-bold w-100">Simpan Perubahan Data</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
/**
 * Fungsi untuk mentransfer data dari baris tabel ke dalam Modal Edit
 * Memanfaatkan atribut data- HTML5 untuk efisiensi transfer variabel
 * @param btn elemen tombol yang memicu event
 */
function tampungDataGadai(btn){
    // Inisialisasi pengambilan data dari atribut tombol
    const id_pem     = btn.getAttribute('data-id');
    const no_akad    = btn.getAttribute('data-akad');
    const jml_pem    = btn.getAttribute('data-jumlah');
    const berat_em   = btn.getAttribute('data-berat');
    const karat_em   = btn.getAttribute('data-karat');
    const lokasi_fis = btn.getAttribute('data-lokasi');

    // Injeksi data ke dalam elemen input formulir modal
    document.getElementById('input_edit_id').value     = id_pem;
    document.getElementById('input_edit_akad').value   = no_akad;
    document.getElementById('input_edit_jumlah').value = jml_pem;
    document.getElementById('input_edit_berat').value  = berat_em;
    document.getElementById('input_edit_karat').value  = karat_em;
    document.getElementById('input_edit_lokasi').value = lokasi_fis;
}
</script>

<?php 
/**
 * Integrasi Footer Sistem
 */
include 'footer.php'; 
?>