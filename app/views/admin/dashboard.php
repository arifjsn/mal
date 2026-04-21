<?php ob_start(); ?>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= $totalLaptops ?? 0 ?></h3>
                <p>Total Laptop</p>
            </div>
            <div class="icon">
                <i class="fas fa-laptop"></i>
            </div>
            <a href="<?= BASE_PATH ?>/admin/laptops" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box" style="background: linear-gradient(135deg, #0f5132 0%, #146c43 100%) !important;">
            <div class="inner">
                <h3 style="color: #fff;"><?= $totalClients ?? 0 ?></h3>
                <p style="color: rgba(255,255,255,0.9);">Total Client</p>
            </div>
            <div class="icon">
                <i class="fas fa-users" style="color: rgba(255,255,255,0.3);"></i>
            </div>
            <a href="<?= BASE_PATH ?>/admin/clients" class="small-box-footer" style="background: rgba(0,0,0,0.2); color: #fff;">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box" style="background: linear-gradient(135deg, #003366 0%, #004080 100%) !important;">
            <div class="inner">
                <h3 style="color: #fff;"><?= $totalTechnicians ?? 0 ?></h3>
                <p style="color: rgba(255,255,255,0.9);">Total Teknisi</p>
            </div>
            <div class="icon">
                <i class="fas fa-tools" style="color: rgba(255,255,255,0.3);"></i>
            </div>
            <a href="<?= BASE_PATH ?>/admin/technicians" class="small-box-footer" style="background: rgba(0,0,0,0.2); color: #fff;">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box" style="background: linear-gradient(135deg, #495057 0%, #6c757d 100%) !important;">
            <div class="inner">
                <h3 style="color: #fff;"><?= count($recentLaptops ?? []) ?></h3>
                <p style="color: rgba(255,255,255,0.9);">Laptop Baru</p>
            </div>
            <div class="icon">
                <i class="fas fa-star" style="color: rgba(255,255,255,0.3);"></i>
            </div>
            <a href="<?= BASE_PATH ?>/admin/laptops" class="small-box-footer" style="background: rgba(0,0,0,0.2); color: #fff;">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list me-2"></i>Laptop Terbaru</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="dashboardLaptopsTable">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Klien</th>
                        <th>Merk</th>
                        <th>Model</th>
                        <th>Serial Number</th>
                        <th>Teknisi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentLaptops)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data laptop</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($recentLaptops as $laptop): ?>
                        <tr>
                            <td data-label="Tanggal"><?= $laptop['input_date'] ? date('d M Y', strtotime($laptop['input_date'])) : '-' ?></td>
                            <td data-label="Klien"><?= htmlspecialchars($laptop['client_name'] ?? '-') ?></td>
                            <td data-label="Merk"><?= htmlspecialchars($laptop['brand_name'] ?? '-') ?></td>
                            <td data-label="Model"><?= htmlspecialchars($laptop['model_name'] ?? '-') ?></td>
                            <td data-label="Serial Number"><code><?= htmlspecialchars($laptop['serial_number'] ?? '-') ?></code></td>
                            <td data-label="Teknisi"><?= htmlspecialchars($laptop['technician_name'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    /* Mobile responsive table styling */
    @media (max-width: 767.98px) {
        #dashboardLaptopsTable thead {
            display: none;
        }
        
        #dashboardLaptopsTable tbody tr {
            display: block;
            margin-bottom: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        #dashboardLaptopsTable tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem !important;
            border-bottom: 1px solid #f0f0f0;
            text-align: right;
        }
        
        #dashboardLaptopsTable tbody td:last-child {
            border-bottom: none;
        }
        
        #dashboardLaptopsTable tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--sidebar-dark);
            text-align: left;
            flex: 0 0 40%;
        }
        
        #dashboardLaptopsTable tbody td code {
            text-align: left;
            flex: 1;
        }
    }
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
