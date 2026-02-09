<?php
session_start();
// Cek apakah user sudah login?
if($_SESSION['status'] != "login_pegawai"){
    header("location:../index.php?pesan=Belum Login!");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Monitoring Pembiayaan - BSI</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <style>
        :root {
            /* PALET WARNA BSI */
            --bsi-teal: #00A39D;       
            --bsi-teal-dark: #008C87;  
            --bsi-orange: #F37021;     
            --bsi-bg: #F4F6F9;         
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--bsi-bg); 
            font-size: 0.95rem;
        }

        /* --- OVERRIDE BOOTSTRAP --- */
        .bg-primary { background-color: var(--bsi-teal) !important; }
        .text-primary { color: var(--bsi-teal) !important; }
        .btn-primary { background-color: var(--bsi-teal); border-color: var(--bsi-teal); }
        .btn-primary:hover { background-color: var(--bsi-teal-dark); border-color: var(--bsi-teal-dark); }
        
        .btn-warning { background-color: var(--bsi-orange); border-color: var(--bsi-orange); color: white; }
        .btn-warning:hover { color: white; opacity: 0.9; }

        /* --- NAVBAR & SIDEBAR --- */
        .navbar { background-color: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); height: 70px; }
        .navbar-brand { font-weight: 600; color: var(--bsi-teal) !important; display: flex; align-items: center; }
        .logo-nav { height: 40px; margin-right: 10px; }

        .sidebar { min-height: 100vh; background: linear-gradient(180deg, var(--bsi-teal) 0%, var(--bsi-teal-dark) 100%); box-shadow: 2px 0 10px rgba(0,0,0,0.1); z-index: 100; }
        .sidebar .nav-link { color: rgba(255,255,255, 0.85); margin-bottom: 5px; border-radius: 0 25px 25px 0; padding: 12px 20px; font-weight: 400; transition: all 0.3s; }
        .sidebar .nav-link:hover { color: white; background-color: rgba(255,255,255, 0.1); padding-left: 25px; }
        .sidebar .nav-link.active { background-color: white; color: var(--bsi-teal); font-weight: 600; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .sidebar-heading { color: rgba(255,255,255, 0.5); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; margin-top: 20px; padding-left: 20px; }

        .content { padding: 30px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.2s; }
        .card:hover { transform: translateY(-3px); }
        .card-header { background-color: white; border-bottom: 1px solid #eee; font-weight: 600; border-radius: 12px 12px 0 0 !important; }
        
        /* DataTables Customization */
        .page-item.active .page-link { background-color: var(--bsi-teal); border-color: var(--bsi-teal); }
        .table thead { background-color: var(--bsi-teal); color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">
        <img src="../assets/logo.jpg" class="logo-nav" alt="Logo">
        <span>Monitoring BSI</span>
    </a>
    
    <div class="d-flex ms-auto">
        <div class="dropdown text-end">
          <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['nama_lengkap']); ?>&background=00A39D&color=fff" alt="mdo" width="32" height="32" class="rounded-circle">
            <span class="ms-2 fw-bold text-secondary"><?php echo $_SESSION['nama_lengkap']; ?></span>
          </a>
          
          <ul class="dropdown-menu dropdown-menu-end text-small shadow">
            <li><span class="dropdown-header">Pengaturan Akun</span></li>
            <li><a class="dropdown-item" href="ganti_password.php"><i class="fas fa-key me-2"></i> Ganti Password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Sign out</a></li>
          </ul>
        </div>
    </div>
  </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div style="height: 70px;"></div>