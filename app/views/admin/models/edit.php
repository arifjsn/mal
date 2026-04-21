<?php ob_start(); ?>

<style>
    /* Custom select height for Models page only */
    #brand_id + .bootstrap-select .dropdown-toggle {
        padding: 0.25rem 2.25rem 0.25rem 0.75rem !important;
        height: 31px !important;
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
    }
</style>

<div class="card">
    <div class="card-header">
        <a href="<?= BASE_PATH ?>/admin/models" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form action="<?= BASE_PATH ?>/admin/models/<?= $model['id'] ?>" method="POST">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="brand_id" class="form-label">Brand <span class="text-danger">*</span></label>
                    <select class="selectpicker form-control" id="brand_id" name="brand_id" data-live-search="true" required>
                        <option value="">Pilih Brand</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= $brand['id'] ?>" <?= $brand['id'] == $model['brand_id'] ? 'selected' : '' ?>><?= htmlspecialchars($brand['name'] ?? '') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="name" class="form-label">Nama Model <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($model['name'] ?? '') ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="<?= BASE_PATH ?>/admin/models" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
