<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-tag me-2"></i>Daftar Brand</h3>
        <div class="card-tools">
            <a href="<?= BASE_PATH ?>/admin/brands/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Brand
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-striped datatable">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Brand</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (empty($brands)): 
                ?>
                <tr>
                    <td colspan="3" class="text-center">Belum ada data</td>
                </tr>
                <?php 
                else: 
                    $no = 1;
                    foreach ($brands as $brand): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($brand['name'] ?? '-') ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= BASE_PATH ?>/admin/brands/<?= $brand['id'] ?>/edit" class="btn btn-info btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete('/mal/admin/brands/<?= $brand['id'] ?>', 'Brand ini')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php 
                    endforeach; 
                endif; 
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
