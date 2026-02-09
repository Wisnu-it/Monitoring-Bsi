<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Keamanan Akun</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-start border-4 border-warning">
            <div class="card-body p-4">
                <h5 class="card-title text-primary fw-bold mb-4"><i class="fas fa-key me-2"></i>Ubah Password</h5>
                
                <?php if(isset($_GET['pesan'])): ?>
                    <?php if($_GET['pesan'] == 'sukses'): ?>
                        <div class="alert alert-success">Password berhasil diperbarui!</div>
                    <?php else: ?>
                        <div class="alert alert-danger"><?php echo $_GET['pesan']; ?></div>
                    <?php endif; ?>
                <?php endif; ?>

                <form action="proses_ganti_password.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Password Saat Ini</label>
                        <input type="password" name="pass_lama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Password Baru</label>
                        <input type="password" name="pass_baru" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small">Ulangi Password Baru</label>
                        <input type="password" name="konfirmasi" class="form-control" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="ganti" class="btn btn-warning text-white fw-bold">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i> <strong>Info Keamanan</strong><br>
            Disarankan menggunakan kombinasi huruf dan angka. Jangan berikan password Anda kepada siapa pun, termasuk petugas bank.
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>