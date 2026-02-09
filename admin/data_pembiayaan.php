<?php 
/**
 * SISTEM MONITORING PEMBIAYAAN - BANK SYARIAH INDONESIA
 * KCP BANJAR KERTAK HANYAR
 * * Halaman: Data Pembiayaan Umum (Non-Gadai)
 * Fitur: Auto-Update Kolektibilitas, Filter SQL, Search Engine, & Modal Management
 * Programmer: Wisnu Setia Budi
 */

// Menonaktifkan error warning agar tampilan antarmuka saat demo tetap bersih
error_reporting(0); 

include 'header.php'; 
include 'sidebar.php'; 
include '../config/koneksi.php';

// =========================================================================
// 1. LOGIKA BISNIS: AUTO-UPDATE STATUS KOLEKTIBILITAS (CRON-JOB ALTERNATIVE)
// =========================================================================
// Logika: Jika tanggal hari ini melewati tanggal jatuh tempo nasabah 
// dan statusnya masih 'Lancar', maka sistem otomatis menurunkannya ke 'Diragukan'
$tgl_sekarang = date('Y-m-d');
$sql_auto_update = "UPDATE pembiayaan 
                    SET kolektibilitas = 'Diragukan' 
                    WHERE tanggal_jatuh_tempo < '$tgl_sekarang' 
                    AND kolektibilitas = 'Lancar'";
mysqli_query($koneksi, $sql_auto_update);

// =========================================================================
// 2. SISTEM PENCARIAN DATA (DYNAMIC SEARCH)
// =========================================================================
$where_clause = "";
$keyword = "";

if (isset($_GET['cari']) && !empty($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['cari']);
    // Mencari berdasarkan Nama Lengkap Nasabah atau Nomor Akad
    $where_clause = " AND (nasabah.nama_lengkap LIKE '%$keyword%' OR pembiayaan.no_akad LIKE '%$keyword%')";
}
?>

<style>
    /* DESAIN CSS KHUSUS UNTUK TABEL MONITORING BSI */
    .tabel-spesial {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 14px;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }

    /* Header Tabel dengan Style Dark Bootstrap */
    .tabel-spesial thead {
        background-color: #343a40;
        color: #ffffff;
    }

    .tabel-spesial th {
        padding: 15px;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .tabel-spesial td {
        padding: 12px 15px;
        border-bottom: 1px solid #eeeeee;
        vertical-align: middle;
    }

    /* Efek Hover Baris agar Interaktif */
    .tabel-spesial tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease;
    }

    /* Standarisasi Tombol Aksi Kustom */
    .btn-aksi {
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
        color: #fff;
        font-size: 12px;
        margin-right: 2px;
        border: none;
        cursor: pointer;
        display: inline-block;
        transition: 0.3s;
    }
    
    .btn-aksi:hover { opacity: 0.85; color: #fff; }

    .bg-biru-bsi   { background-color: #0d6efd; } /* Untuk Cetak Surat */
    .bg-kuning-bsi { background-color: #ffc107; color: #212529; } /* Untuk Edit Data */
    .bg-merah-bsi  { background-color: #dc3545; } /* Untuk Hapus Data */
    
    /* Indikator Jatuh Tempo */
    .text-warning-custom { color: #856404; font-weight: bold; }
    .text-danger-custom { color: #721c24; font-weight: bold; }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-file-invoice-dollar me-2"></i>Data Pembiayaan Nasabah</h1>

    <div class="btn-toolbar mb-2 mb-md-0">
        <form action="" method="GET" class="d-flex me-3">
            <div class="input-group">
                <input type="text" name="cari" class="form-control form-control-sm"
                    placeholder="Nama / Nomor Akad..."
                    value="<?php echo $keyword; ?>">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>

        <a href="cetak_pembiayaan.php" target="_blank" class="btn btn-sm btn-success me-2">
            <i class="fas fa-print me-1"></i> Cetak Laporan
        </a>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalBaru">
            <i class="fas fa-plus-circle me-1"></i> Input Akad Baru
        </button>
    </div>
</div>

<?php if (isset($_GET['pesan'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> <strong>Sistem:</strong> <?php echo $_GET['pesan']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="tabel-spesial">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nasabah & Identitas</th>
                <th width="15%">Produk & No. Akad</th>
                <th width="15%">Nominal & Tenor</th>
                <th width="15%">Jatuh Tempo</th>
                <th width="10%">Status Kolek</th>
                <th width="20%">Aksi Manajerial</th>
            </tr>
        </thead>
        <tbody>
            <?php
            /**
             * SQL QUERY: Menggabungkan data Pembiayaan dan Nasabah
             * Filter: Mengeluarkan produk 'Gadai' dan 'Cicil Emas' karena sudah ada menu Arisip sendiri
             */
            $query_sql = "SELECT pembiayaan.*, nasabah.nama_lengkap, nasabah.cif 
                          FROM pembiayaan 
                          JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah 
                          WHERE kategori_produk NOT LIKE '%Gadai%' 
                          AND kategori_produk NOT LIKE '%Cicil%'
                          $where_clause 
                          ORDER BY id_pembiayaan DESC";

            $eksekusi_query = mysqli_query($koneksi, $query_sql);

            // Validasi Data Kosong
            if (mysqli_num_rows($eksekusi_query) == 0) {
                echo "<tr><td colspan='7' class='text-center py-5 text-muted fw-bold'>Data Pembiayaan Tidak Ditemukan atau Belum Diinput.</td></tr>";
            }

            $nomor = 1;
            while ($row = mysqli_fetch_assoc($eksekusi_query)) :

                // Formatting Data untuk Tampilan User Friendly
                $nominal_rp = "Rp " . number_format($row['jumlah_pembiayaan'], 0, ',', '.');
                $kolektibilitas = $row['kolektibilitas'];
                $tgl_tempo_format = date('d-m-Y', strtotime($row['tanggal_jatuh_tempo']));

                // Logika Pengecekan Keterlambatan
                $jatuh_tempo = $row['tanggal_jatuh_tempo'];
                $hari_ini = date('Y-m-d');
                $lewat_waktu = ($hari_ini > $jatuh_tempo);

                // Penentuan Warna Badge Status Kolektibilitas
                $bg_status = "#28a745"; // Lancar (Hijau)
                if ($kolektibilitas == 'Diragukan') $bg_status = "#fd7e14"; // Oranye
                if ($kolektibilitas == 'Macet')     $bg_status = "#dc3545"; // Merah
                if ($kolektibilitas == 'Kurang Lancar') $bg_status = "#ffc107"; // Kuning

                // Sanitasi data untuk keamanan Modal JavaScript
                $nama_nasabah_clean = htmlspecialchars($row['nama_lengkap'], ENT_QUOTES);
                $no_akad_clean = htmlspecialchars($row['no_akad'], ENT_QUOTES);
            ?>
                <tr>
                    <td class="text-center"><?php echo $nomor++; ?></td>
                    <td>
                        <strong class="text-dark"><?php echo $nama_nasabah_clean; ?></strong><br>
                        <small class="text-muted">CIF: <?php echo $row['cif']; ?></small>
                    </td>
                    <td>
                        <span class="badge bg-info text-dark" style="font-size: 10px;"><?php echo $row['kategori_produk']; ?></span><br>
                        <small class="fw-bold"><?php echo $no_akad_clean; ?></small>
                    </td>
                    <td>
                        <span class="text-primary fw-bold"><?php echo $nominal_rp; ?></span><br>
                        <small class="text-secondary"><?php echo $row['tenor']; ?> Bulan Masa Angsuran</small>
                    </td>
                    <td>
                        <span style="<?php echo ($lewat_waktu && $kolektibilitas != 'Lancar') ? 'color:red; font-weight:bold;' : ''; ?>">
                            <?php echo $tgl_tempo_format; ?>
                        </span>
                        <?php if ($lewat_waktu && $kolektibilitas == 'Lancar'): ?>
                            <br><small class="text-danger small-italic">(Terdeteksi Menunggak)</small>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <span style="background-color: <?php echo $bg_status; ?>; color: white; padding: 5px 10px; border-radius: 12px; font-size: 10px; font-weight: 700; display: block; width: 100px; margin: 0 auto;">
                            <?php echo strtoupper($kolektibilitas); ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="cetak_surat.php?id=<?php echo $row['id_pembiayaan']; ?>"
                            target="_blank"
                            class="btn-aksi bg-biru-bsi"
                            title="Cetak Surat Perjanjian">
                            <i class="fas fa-file-contract"></i>
                        </a>

                        <button type="button" class="btn-aksi bg-kuning-bsi"
                            data-bs-toggle="modal" data-bs-target="#modalEdit"
                            data-id="<?php echo $row['id_pembiayaan']; ?>"
                            data-akad="<?php echo $no_akad_clean; ?>"
                            data-jumlah="<?php echo $row['jumlah_pembiayaan']; ?>"
                            data-kolek="<?php echo $row['kolektibilitas']; ?>"
                            onclick="isiDataEdit(this)">
                            <i class="fas fa-edit"></i>
                        </button>

                        <a href="proses_pembiayaan.php?hapus=<?php echo $row['id_pembiayaan']; ?>"
                            class="btn-aksi bg-merah-bsi"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus data akad nasabah <?php echo $nama_nasabah_clean; ?> dari sistem?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalBaru" tabindex="-1" aria-labelledby="modalBaruLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalBaruLabel"><i class="fas fa-folder-plus me-2"></i>Formulir Akad Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proses_pembiayaan.php" method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 border-end">
                            <h6 class="text-primary fw-bold mb-3 border-bottom pb-1">Data Identitas Akad</h6>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Pilih Nasabah</label>
                                <select name="id_nasabah" class="form-select border-primary" required>
                                    <option value="">-- Cari Nasabah --</option>
                                    <?php
                                    $q_ambil_nasabah = mysqli_query($koneksi, "SELECT * FROM nasabah ORDER BY nama_lengkap ASC");
                                    while ($n = mysqli_fetch_assoc($q_ambil_nasabah)) {
                                        echo "<option value='" . $n['id_nasabah'] . "'>" . $n['nama_lengkap'] . " (" . $n['cif'] . ")</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor Akad</label>
                                <input type="text" name="no_akad" class="form-control" required placeholder="Contoh: AKD-2026-XXXX">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori Produk</label>
                                <select name="kategori_produk" id="kategori_pilihan" class="form-select" onchange="sinkronisasiEmas()">
                                    <option value="Pembiayaan Umum">Pembiayaan Umum</option>
                                    <option value="Gadai">Gadai Emas (Rahn)</option>
                                    <option value="Cicil Emas">Cicil Emas</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary fw-bold mb-3 border-bottom pb-1">Detail Finansial</h6>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Jumlah Pencairan (Rp)</label>
                                <input type="number" name="jumlah" class="form-control" required placeholder="Masukkan angka tanpa titik">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Margin Keuntungan (%)</label>
                                <input type="number" step="0.01" name="margin_keuntungan" class="form-control" value="0">
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-bold text-success">Tgl Mulai</label>
                                    <input type="date" name="tgl_mulai" class="form-control" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-bold text-danger">Jatuh Tempo</label>
                                    <input type="date" name="tgl_tempo" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tenor Pembiayaan (Bulan)</label>
                                <input type="number" name="tenor" class="form-control" required placeholder="Contoh: 12">
                            </div>
                        </div>
                    </div>
                    
                    <div id="form_spesifik_emas" style="display:none; background:#fff3cd; padding:15px; border-radius:8px; border: 1px solid #ffeeba;">
                        <h6 class="text-warning-emphasis fw-bold mb-2"><i class="fas fa-gem me-1"></i> Spesifikasi Agunan Emas</h6>
                        <div class="row">
                            <div class="col-4"><label class="small fw-bold">Berat (Gr)</label><input type="number" step="0.01" name="berat" class="form-control"></div>
                            <div class="col-4"><label class="small fw-bold">Karat</label><input type="number" name="karat" class="form-control"></div>
                            <div class="col-4"><label class="small fw-bold">Lokasi Rak</label><input type="text" name="lokasi" class="form-control" placeholder="Lemari A"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                    <button type="submit" name="simpan" class="btn btn-primary fw-bold">Simpan Akad Ke Sistem</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content shadow">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Update Status Nasabah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses_pembiayaan.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_pembiayaan" id="edit_id_pk">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nomor Akad</label>
                        <input type="text" name="no_akad" id="edit_no_akad_display" class="form-control" readonly style="background-color:#f1f1f1;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Status Kolektibilitas Baru</label>
                        <select name="kolektibilitas" id="edit_kolek_select" class="form-select border-primary fw-bold">
                            <option value="Lancar">Lancar</option>
                            <option value="Kurang Lancar">Kurang Lancar</option>
                            <option value="Diragukan">Diragukan</option>
                            <option value="Macet">Macet</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pembaruan Sisa Plafond (Rp)</label>
                        <input type="number" name="jumlah" id="edit_jumlah_input" class="form-control">
                        <small class="text-muted">Kosongkan jika tidak ada perubahan nominal.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="update" class="btn btn-warning w-100 fw-bold">Simpan Perubahan Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    /**
     * Mengatur visibilitas inputan emas berdasarkan pilihan kategori produk
     */
    function sinkronisasiEmas() {
        var kategori = document.getElementById("kategori_pilihan").value;
        var formEmas = document.getElementById("form_spesifik_emas");
        
        // Form emas hanya tampil jika kategori produk adalah Gadai atau Cicil Emas
        if(kategori === "Gadai" || kategori === "Cicil Emas") {
            formEmas.style.display = "block";
        } else {
            formEmas.style.display = "none";
        }
    }

    /**
     * Memindahkan data dari atribut tombol aksi ke dalam field formulir Modal Edit
     * @param btn element tombol yang diklik
     */
    function isiDataEdit(btn) {
        var id = btn.getAttribute('data-id');
        var akad = btn.getAttribute('data-akad');
        var jumlah = btn.getAttribute('data-jumlah');
        var kolek = btn.getAttribute('data-kolek');

        document.getElementById('edit_id_pk').value = id;
        document.getElementById('edit_no_akad_display').value = akad;
        document.getElementById('edit_jumlah_input').value = jumlah;
        
        // Memastikan nilai status terpilih sesuai dengan data di tabel
        var statusFormat = kolek.charAt(0).toUpperCase() + kolek.slice(1);
        document.getElementById('edit_kolek_select').value = statusFormat;
    }
</script>

<?php 
/**
 * Integrasi Footer Sistem
 */
include 'footer.php'; 
?>