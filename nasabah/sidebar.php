<?php 
$page = basename($_SERVER['PHP_SELF']); 
include '../config/koneksi.php'; 

$id_nasabah_login = $_SESSION['id_nasabah'];
$q_notif = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pesan WHERE id_nasabah = '$id_nasabah_login' AND status_baca = 0");
$d_notif = mysqli_fetch_assoc($q_notif);
$jml_pesan = $d_notif['total'];
?>

<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky pt-3">
        
        <div class="px-3 mb-3 text-white-50 small text-uppercase">Menu Utama</div>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'index.php') ? 'active' : ''; ?>" href="index.php">
                    <i class="fas fa-home me-2"></i> Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'ringkasan.php' || $page == 'detail.php') ? 'active' : ''; ?>" href="ringkasan.php">
                    <i class="fas fa-wallet me-2"></i> Ringkasan Pembiayaan
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'pesan.php') ? 'active' : ''; ?>" href="pesan.php">
                    <i class="fas fa-envelope me-2"></i> Kotak Masuk 
                    <?php if($jml_pesan > 0): ?>
                        <span class="badge bg-danger ms-auto shadow-sm"><?php echo $jml_pesan; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            
            <hr class="text-white-50 mx-3 my-4">
            
            <li class="nav-item">
                <a class="nav-link text-warning" href="../logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i> Keluar
                </a>
            </li>
        </ul>
    </div>
</nav>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content">
    <div style="margin-top: 10px;"></div>