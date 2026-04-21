<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <a href="<?= BASE_PATH ?>/admin/technicians" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form action="<?= BASE_PATH ?>/admin/technicians/<?= $technician['id'] ?>" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Technician <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($technician['name'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($technician['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Telepon</label>
                <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($technician['phone'] ?? '') ?>">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="<?= BASE_PATH ?>/admin/technicians" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
