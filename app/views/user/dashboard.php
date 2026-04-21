<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">💻 Laptop Saya</h3>
    </div>
    <div class="card-body">
        <table class="table table-striped datatable">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Tanggal</th>
                    <th>Merk</th>
                    <th>Model</th>
                    <th>Serial Number</th>
                    <th>Windows</th>
                    <th>Office</th>
                    <th>Teknisi</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (empty($laptops)): 
                ?>
                <tr>
                    <td colspan="9" class="text-center">Anda belum memiliki data laptop</td>
                </tr>
                <?php 
                else: 
                    $no = 1;
                    foreach ($laptops as $laptop): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d M Y', strtotime($laptop['input_date'] ?? 'now')) ?></td>
                    <td><?= htmlspecialchars($laptop['brand_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($laptop['model_name'] ?? '-') ?></td>
                    <td><code><?= htmlspecialchars($laptop['serial_number'] ?? '-') ?></code></td>
                    <td><span class="badge badge-primary"><?= htmlspecialchars($laptop['windows_license_type'] ?? '-') ?></span></td>
                    <td><?= htmlspecialchars($laptop['office_type_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($laptop['technician_name'] ?? '-') ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= BASE_PATH ?>/user/laptops/<?= $laptop['id'] ?>" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <a href="<?= BASE_PATH ?>/user/laptops/<?= $laptop['id'] ?>/print" class="btn btn-success btn-sm" target="_blank">
                                <i class="fas fa-print"></i> Print
                            </a>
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
require __DIR__ . '/../layouts/main.php';
?>
