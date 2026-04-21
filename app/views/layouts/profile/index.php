<?php ob_start(); ?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">📋 Informasi Profil</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">Nama Lengkap</th>
                        <td>: <?= htmlspecialchars($user['name'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <th>Username</th>
                        <td>: <?= htmlspecialchars($user['username'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>: <?= htmlspecialchars($user['email'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>: 
                            <span class="badge <?= $user['role'] === 'admin' ? 'badge-danger' : 'badge-info' ?>">
                                <?= $user['role'] === 'admin' ? 'Administrator' : 'Pengguna' ?>
                            </span>
                        </td>
                    </tr>
                    <?php if ($client): ?>
                    <tr>
                        <th>Klien</th>
                        <td>: <?= htmlspecialchars($client['name'] ?? '') ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
            <div class="card-footer">
                <a href="<?= BASE_PATH ?>/profile/edit" class="btn btn-primary btn-sm">
                    <i class="fas fa-edit"></i> Edit Profil
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🔒 Keamanan</h3>
            </div>
            <div class="card-body">
                <p>Untuk mengganti kata sandi, klik tombol di bawah:</p>
                <a href="<?= BASE_PATH ?>/profile/change-password" class="btn btn-warning btn-sm">
                    <i class="fas fa-key"></i> Ganti Kata Sandi
                </a>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../main.php';
?>
