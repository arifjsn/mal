<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">🔧 Daftar Technician</h3>
        <div class="card-tools">
            <a href="<?= BASE_PATH ?>/admin/technicians/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Technician
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-striped datatable">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (empty($technicians)): 
                ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data</td>
                </tr>
                <?php 
                else: 
                    $no = 1;
                    foreach ($technicians as $technician): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($technician['name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($technician['email'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($technician['phone'] ?? '-') ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= BASE_PATH ?>/admin/technicians/<?= $technician['id'] ?>/edit" class="btn btn-info btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete('/mal/admin/technicians/<?= $technician['id'] ?>', 'Technician ini')">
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
