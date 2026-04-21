<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-word me-2"></i>Daftar Office Type</h3>
        <div class="card-tools">
            <a href="<?= BASE_PATH ?>/admin/office-types/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Office Type
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-striped datatable">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Office Type</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (empty($officeTypes)): 
                ?>
                <tr>
                    <td colspan="3" class="text-center">Belum ada data</td>
                </tr>
                <?php 
                else: 
                    $no = 1;
                    foreach ($officeTypes as $officeType): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($officeType['name'] ?? '') ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= BASE_PATH ?>/admin/office-types/<?= $officeType['id'] ?>/edit" class="btn btn-info btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete('/mal/admin/office-types/<?= $officeType['id'] ?>', 'Office Type ini')">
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
