<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Ganti Password Akun</h1>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary"><i class="fas fa-lock me-2"></i>Form Ganti Password</h6>
            </div>
            <div class="card-body p-4">
                
                <?php if(isset($_GET['pesan'])): ?>
                    <?php if($_GET['pesan'] == 'sukses'): ?>
                        <div class="alert alert-success">Password berhasil diubah! Silakan login ulang.</div>
                    <?php else: ?>
                        <div class="alert alert-danger"><?php echo $_GET['pesan']; ?></div>
                    <?php endif; ?>
                <?php endif; ?>

                <form action="proses_ganti_password.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="pass_lama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="pass_baru" class="form-control" required minlength="5">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi" class="form-control" required minlength="5">
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="ganti" class="btn btn-primary">Simpan Password Baru</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>