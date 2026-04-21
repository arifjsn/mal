<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <a href="<?= BASE_PATH ?>/admin/brands" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form action="<?= BASE_PATH ?>/admin/brands" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Brand <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="<?= BASE_PATH ?>/admin/brands" class="btn btn-secondary ml-2">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
