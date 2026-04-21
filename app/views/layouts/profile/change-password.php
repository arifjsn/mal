<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <a href="<?= BASE_PATH ?>/profile" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form action="/profile/change-password" method="POST">
            <div class="mb-3">
                <label for="current_password" class="form-label">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="current_password" name="current_password" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="new_password" class="form-label">Kata Sandi Baru <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
                    <small class="text-muted">Minimal 6 karakter</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="confirm_password" class="form-label">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                </div>
            </div>

            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> 
                <strong>Penting:</strong> Pastikan Anda mengingat kata sandi baru. Anda akan perlu logout dan login kembali dengan kata sandi baru.
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning mr-2"><i class="fas fa-key"></i> Ubah Kata Sandi</button>
                <a href="<?= BASE_PATH ?>/profile" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../main.php';
?>
