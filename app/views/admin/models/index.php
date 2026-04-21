<?php ob_start(); ?>

<style>
    /* Custom select height for Models page only */
    #filterBrand + .bootstrap-select .dropdown-toggle {
        padding: 0.25rem 2.25rem 0.25rem 0.75rem !important;
        height: 31px !important;
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
    }
</style>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="card-title mb-0"><i class="fas fa-mobile-alt me-2"></i>Daftar Model Laptop</h3>
            </div>
            <div class="col-md-6">
                <div class="card-tools d-flex justify-content-end flex-wrap">
                    <div class="input-group input-group-sm" style="width: 180px; margin-right: 10px;">
                        <select class="form-control selectpicker" id="filterBrand" data-live-search="true" title="Semua Brand">
                            <option value="">Semua Brand</option>
                            <?php foreach ($brands as $brand): ?>
                                <option value="<?= $brand['id'] ?>"><?= htmlspecialchars($brand['name'] ?? '') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <a href="<?= BASE_PATH ?>/admin/models/create" class="btn btn-primary btn-sm" style="height: 31px; display: inline-flex; align-items: center;">
                        <i class="fas fa-plus"></i> <span class="d-none d-sm-inline ms-1">Tambah Model</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-striped datatable">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Brand</th>
                    <th>Nama Model</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (empty($models)): 
                ?>
                <tr>
                    <td colspan="4" class="text-center">Belum ada data</td>
                </tr>
                <?php 
                else: 
                    $no = 1;
                    foreach ($models as $model): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($model['brand_name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($model['name'] ?? '') ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= BASE_PATH ?>/admin/models/<?= $model['id'] ?>/edit" class="btn btn-info btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete('/mal/admin/models/<?= $model['id'] ?>', 'Model ini')">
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

<script>
$(document).ready(function() {
    // Wait for DataTables and selectpicker to be ready
    setTimeout(function() {
        var table = $('.datatable').DataTable();

        // Brand filter - search by brand NAME (column 1)
        $('#filterBrand').on('change', function() {
            var brandId = $(this).val();
            
            if (!brandId) {
                // Clear filter - show all
                table.column(1).search('').draw();
                return;
            }
            
            // Get the brand name from the selected option
            var brandName = $('#filterBrand option:selected').text();
            
            // Filter by brand name (exact match)
            table.column(1).search('^' + brandName + '$', true, false).draw();
        });
    }, 300);
});
</script>
