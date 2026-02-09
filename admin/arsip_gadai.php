<?php 
// Mematikan warning agar tampilan tetap profesional saat presentasi
error_reporting(0); 

include 'header.php'; 
include 'sidebar.php'; 
include '../config/koneksi.php';

// Logika Pencarian Data di Arsip
$where_clause = "";
$keyword = "";
if(isset($_GET['cari']) && !empty($_GET['cari'])){
    $keyword = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $where_clause = " AND (nasabah.nama_lengkap LIKE '%$keyword%' OR pembiayaan.no_akad LIKE '%$keyword%')";
}
?>

<style>
    .tabel-spesial { width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 14px; background-color: #fff; border: 1px solid #ddd; }
    .tabel-spesial thead { background-color: #343a40; color: #fff; }
    .tabel-spesial th, .tabel-spesial td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
    .tabel-spesial tbody tr:hover { background-color: #f1f1f1; }
    
    /* Styling Tombol Aksi */
    .btn-kecil { padding: 5px 10px; border-radius: 4px; text-decoration: none; color: white; font-size: 12px; margin-right: 2px; border: none; cursor: pointer; display: inline-block; }
    .btn-biru { background-color: #0d6efd; } /* Tombol Surat */
    .btn-kuning { background-color: #ffc107; color: black; } /* Tombol Edit */
    .btn-merah { background-color: #dc3545; } /* Tombol Hapus */
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Arsip Gadai & Cicil Emas</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <form action="" method="GET" class="d-flex me-3">
            <input type="text" name="cari" class="form-control form-control-sm me-1" placeholder="Cari Nasabah / No Akad..." value="<?php echo $keyword; ?>">
            <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="tabel-spesial">
        <thead>
            <tr>
                <th>No</th>
                <th>Data Nasabah</th>
                <th>Kategori & No. Akad</th>
                <th>Nominal Pembiayaan</th>
                <th>Detail Agunan (Emas)</th>
                <th>Status Kolek</th>
                <th width="120px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query untuk memfilter hanya produk Gadai dan Cicil Emas
            $query = "SELECT pembiayaan.*, nasabah.nama_lengkap, nasabah.cif 
                      FROM pembiayaan 
                      JOIN nasabah ON pembiayaan.id_nasabah = nasabah.id_nasabah 
                      WHERE (kategori_produk LIKE '%Gadai%' OR kategori_produk LIKE '%Cicil%')
                      $where_clause 
                      ORDER BY id_pembiayaan DESC";
            
            $result = mysqli_query($koneksi, $query);
            $no = 1;
            while($row = mysqli_fetch_assoc($result)) :
                // Menentukan warna status kolektibilitas
                $warna_status = ($row['kolektibilitas'] == 'LANCAR') ? "#28a745" : "#fd7e14";
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>
                    <strong><?php echo $row['nama_lengkap']; ?></strong><br>
                    <small class="text-muted">CIF: <?php echo $row['cif']; ?></small>
                </td>
                <td>
                    <span class="badge bg-warning text-dark"><?php echo $row['kategori_produk']; ?></span><br>
                    <small><?php echo $row['no_akad']; ?></small>
                </td>
                <td>Rp <?php echo number_format($row['jumlah_pembiayaan'], 0, ',', '.'); ?></td>
                <td>
                    <small>
                        Berat: <?php echo $row['berat_emas']; ?> gr | Karat: <?php echo $row['karat_emas']; ?><br>
                        <i class="fas fa-box"></i> Lokasi: <?php echo $row['lokasi_penyimpanan']; ?>
                    </small>
                </td>
                <td>
                    <span style="background:<?php echo $warna_status; ?>; color:white; padding:3px 8px; border-radius:10px; font-size:11px; font-weight:bold;">
                        <?php echo strtoupper($row['kolektibilitas']); ?>
                    </span>
                </td>
                <td>
                    <a href="cetak_surat.php?id=<?php echo $row['id_pembiayaan']; ?>" 
                       target="_blank" 
                       class="btn-kecil btn-biru" 
                       title="Lihat Surat Perjanjian">
                       <i class="fas fa-file-contract"></i>
                    </a>

                    <a href="edit_pembiayaan.php?id=<?php echo $row['id_pembiayaan']; ?>" 
                       class="btn-kecil btn-kuning" 
                       title="Edit Data">
                       <i class="fas fa-edit"></i>
                    </a>

                    <a href="proses_pembiayaan.php?hapus=<?php echo $row['id_pembiayaan']; ?>" 
                       class="btn-kecil btn-merah" 
                       onclick="return confirm('Apakah Anda yakin ingin menghapus data arsip ini?')"
                       title="Hapus Arsip">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="7" style="text-align:center; padding:20px; color:red;">Data arsip gadai tidak ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>