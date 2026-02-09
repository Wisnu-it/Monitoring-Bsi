<?php
session_start();
// Cek apakah user sudah login sebagai NASABAH?
if($_SESSION['status'] != "login_nasabah"){
    header("location:../index.php?pesan=Silakan Login Terlebih Dahulu!");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSI Mobile Web - Nasabah</title>
    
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

        /* Override Bootstrap */
        .bg-primary { background-color: var(--bsi-teal) !important; }
        .text-primary { color: var(--bsi-teal) !important; }
        .btn-primary { background-color: var(--bsi-teal); border-color: var(--bsi-teal); }
        .btn-primary:hover { background-color: var(--bsi-teal-dark); border-color: var(--bsi-teal-dark); }
        .btn-outline-primary { color: var(--bsi-teal); border-color: var(--bsi-teal); }
        .btn-outline-primary:hover { background-color: var(--bsi-teal); color: white; }

        /* Navbar & Sidebar */
        .navbar { background-color: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); height: 70px; }
        .logo-nav { height: 40px; margin-right: 10px; }
        
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, var(--bsi-teal) 0%, var(--bsi-teal-dark) 100%); box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .sidebar .nav-link { color: rgba(255,255,255, 0.85); margin-bottom: 5px; border-radius: 0 25px 25px 0; padding: 12px 20px; transition: all 0.3s; }
        .sidebar .nav-link:hover { background-color: rgba(255,255,255, 0.1); padding-left: 25px; color: white; }
        .sidebar .nav-link.active { background-color: white; color: var(--bsi-teal); font-weight: 600; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }

        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.2s; }
        .card:hover { transform: translateY(-3px); }
        .card-header { background-color: white; border-bottom: 1px solid #eee; border-radius: 12px 12px 0 0 !important; font-weight: 600; }
        
        /* DataTables Customization */
        .page-item.active .page-link { background-color: var(--bsi-teal); border-color: var(--bsi-teal); }
        .content { padding: 30px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 text-primary fw-bold" href="#">
        <img src="../assets/logo.jpg" class="logo-nav" alt="Logo"> BSI Mobile Web
    </a>
    
    <div class="d-flex ms-auto">
        <div class="dropdown text-end">
          <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['nama_lengkap']); ?>&background=F37021&color=fff" alt="mdo" width="32" height="32" class="rounded-circle">
            <span class="ms-2 fw-bold text-secondary d-none d-md-inline"><?php echo $_SESSION['nama_lengkap']; ?></span>
          </a>
          
          <ul class="dropdown-menu dropdown-menu-end text-small shadow">
            <li><span class="dropdown-header">Akun Saya</span></li>
            <li><a class="dropdown-item" href="ganti_password.php"><i class="fas fa-key me-2"></i> Ganti Password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a></li>
          </ul>
        </div>
    </div>
  </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div style="height: 70px;"></div>