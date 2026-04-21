<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users me-2"></i>Daftar Client</h3>
        <div class="card-tools">
            <a href="<?= BASE_PATH ?>/admin/clients/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Client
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
                    <th>Alamat</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (empty($clients)): 
                ?>
                <tr>
                    <td colspan="6" class="text-center">Belum ada data</td>
                </tr>
                <?php 
                else: 
                    $no = 1;
                    foreach ($clients as $client): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($client['name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($client['email'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($client['phone'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($client['address'] ?? '-') ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= BASE_PATH ?>/admin/clients/<?= $client['id'] ?>/edit" class="btn btn-info btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete('/mal/admin/clients/<?= $client['id'] ?>', 'Client ini')">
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
