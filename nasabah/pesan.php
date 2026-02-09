<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
$id_nasabah = $_SESSION['id_nasabah'];
mysqli_query($koneksi, "UPDATE pesan SET status_baca = 1 WHERE id_nasabah = '$id_nasabah'");
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Kotak Masuk</h1>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="list-group list-group-flush">
                <?php
                $query = "SELECT * FROM pesan WHERE id_nasabah = '$id_nasabah' ORDER BY tanggal DESC";
                $result = mysqli_query($koneksi, $query);
                
                if(mysqli_num_rows($result) > 0){
                    while($pesan = mysqli_fetch_assoc($result)) :
                        $icon = ($pesan['pengirim'] == 'Sistem Otomatis') ? 'fa-robot text-warning' : 'fa-user-tie text-primary';
                ?>
                <div class="list-group-item list-group-item-action p-4">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1 fw-bold text-dark">
                            <i class="fas <?php echo $icon; ?> me-2"></i> <?php echo $pesan['judul']; ?>
                        </h5>
                        <small class="text-muted"><?php echo date('d M Y, H:i', strtotime($pesan['tanggal'])); ?></small>
                    </div>
                    <p class="mb-1 mt-2 text-secondary"><?php echo $pesan['isi_pesan']; ?></p>
                    <small class="text-primary fw-bold">Dari: <?php echo $pesan['pengirim']; ?></small>
                </div>
                <?php 
                    endwhile; 
                } else {
                    echo "<div class='p-5 text-center text-muted'><i class='fas fa-inbox fa-3x mb-3'></i><br>Tidak ada pesan masuk.</div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>