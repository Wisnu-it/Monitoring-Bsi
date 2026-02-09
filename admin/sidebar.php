<?php 
$page = basename($_SERVER['PHP_SELF']); 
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

            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>Administrasi</span>
            </h6>

            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'data_nasabah.php') ? 'active' : ''; ?>" href="data_nasabah.php">
                    <i class="fas fa-users me-2"></i> Data Nasabah (KYC)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'data_pembiayaan.php') ? 'active' : ''; ?>" href="data_pembiayaan.php">
                    <i class="fas fa-file-invoice-dollar me-2"></i> Data Pembiayaan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'data_gadai.php') ? 'active' : ''; ?>" href="data_gadai.php">
                    <i class="fas fa-box-open me-2"></i> Arsip Gadai & Emas
                </a>
            </li>

            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>Operasional & Collection</span>
            </h6>

            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'transaksi.php') ? 'active' : ''; ?>" href="transaksi.php">
                    <i class="fas fa-cash-register me-2"></i> Transaksi Setoran
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'monitoring.php') ? 'active' : ''; ?>" href="monitoring.php">
                    <i class="fas fa-chart-line me-2"></i> Monitoring & Follow Up
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'peta_sebaran.php') ? 'active' : ''; ?>" href="peta_sebaran.php">
                    <i class="fas fa-map-marked-alt me-2"></i> Peta Sebaran Nasabah
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == 'logbook.php') ? 'active' : ''; ?>" href="logbook.php">
                    <i class="fas fa-book me-2"></i> Logbook Kegiatan
                </a>
            </li>
        </ul>

        <div class="mt-5 px-3">
            <a href="../logout.php" class="btn btn-outline-light w-100 btn-sm">
                <i class="fas fa-sign-out-alt me-2"></i> Keluar Sistem
            </a>
        </div>
        
    </div>
</nav>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content">
    <div style="margin-top: 10px;"></div>