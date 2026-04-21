<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users me-2"></i>Daftar Pengguna</h3>
        <div class="card-tools">
            <a href="<?= BASE_PATH ?>/admin/users/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Pengguna
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-striped datatable">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Klien</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (empty($users)): 
                ?>
                <tr>
                    <td colspan="7" class="text-center">Belum ada data pengguna</td>
                </tr>
                <?php 
                else: 
                    $no = 1;
                    foreach ($users as $user): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($user['name'] ?? "") ?></td>
                    <td><?= htmlspecialchars($user['username'] ?? "") ?></td>
                    <td><?= htmlspecialchars($user['email'] ?? "") ?></td>
                    <td>
                        <span class="badge <?= $user['role'] === 'admin' ? 'badge-danger' : 'badge-info' ?>">
                            <?= $user['role'] === 'admin' ? 'Administrator' : 'Pengguna' ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($user['client_name'] ?? '-' ?? "") ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= BASE_PATH ?>/admin/users/<?= $user['id'] ?>/edit" class="btn btn-info btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete('/mal/admin/users/<?= $user['id'] ?>', 'Pengguna ini')" title="Hapus">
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
