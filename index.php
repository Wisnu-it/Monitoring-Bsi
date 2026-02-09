<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Monitoring - BSI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; border-radius: 10px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .btn-bsi { background-color: #00a39d; color: white; font-weight: bold; } 
        .btn-bsi:hover { background-color: #008f89; color: white; }
    </style>
</head>
<body>

    <div class="card login-card p-4">
        <div class="text-center mb-4">
            <h4 class="fw-bold text-dark">Login Sistem Monitoring</h4>
            <p class="text-muted small">PT. Bank Syariah Indonesia - KCP Kertak Hanyar</p>
        </div>

        <?php if(isset($_GET['pesan'])): ?>
            <div class="alert alert-danger py-2 small text-center shadow-sm">
                <i class="fas fa-exclamation-circle me-1"></i> <?php echo $_GET['pesan']; ?>
            </div>
        <?php endif; ?>

        <form action="cek_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username / CIF</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-user text-secondary"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan Username atau CIF" required autofocus>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-lock text-secondary"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary fw-bold py-2">Masuk Aplikasi</button>
            </div>
        </form>
        
        <div class="text-center mt-4 border-top pt-3">
            <small class="text-muted d-block">Sistem Informasi Monitoring Pembiayaan</small>
            <small class="text-muted fw-bold">Tugas PKL - Wisnu Setia Budi</small>
        </div>
    </div>

</body>
</html>