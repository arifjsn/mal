<?php ob_start(); ?>

<!-- Total Laptop Card -->
<div class="row">
    <div class="col-12">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= $totalLaptops ?? 0 ?></h3>
                <p>Total Laptop</p>
            </div>
            <div class="icon">
                <i class="fas fa-laptop"></i>
            </div>
            <a href="<?= BASE_PATH ?>/user/laptops" class="small-box-footer">
                Lihat semua laptop <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Monthly Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">📊 Grafik Laptop Masuk Bulanan</h3>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Laptops -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">💻 Laptop Terbaru</h3>
                <div class="card-tools">
                    <a href="<?= BASE_PATH ?>/user/laptops" class="btn btn-sm btn-primary">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($laptops)): ?>
                    <p class="text-center text-muted">Belum ada data laptop</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Merk</th>
                                    <th>Model</th>
                                    <th>Serial Number</th>
                                    <th>Teknisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach (array_slice($laptops, 0, 5) as $laptop):
                                ?>
                                <tr>
                                    <td><?= $laptop['input_date'] ? date('d M Y', strtotime($laptop['input_date'])) : '-' ?></td>
                                    <td><?= htmlspecialchars($laptop['brand_name'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($laptop['model_name'] ?? '-') ?></td>
                                    <td><code><?= htmlspecialchars($laptop['serial_number'] ?? '-') ?></code></td>
                                    <td><?= htmlspecialchars($laptop['technician_name'] ?? '-') ?></td>
                                </tr>
                                <?php
                                endforeach;
                                ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- jQuery (MUST be loaded first) -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
$(document).ready(function() {
    // Monthly Chart
    var monthlyData = <?= json_encode($monthlyData ?: []) ?>;
    
    console.log('Monthly Data:', monthlyData);
    
    var labels = Object.keys(monthlyData);
    var data = Object.values(monthlyData);
    
    // If no data, show message
    if (labels.length === 0) {
        $('#monthlyChart').parent().html('<p class="text-center text-muted py-5">Belum ada data untuk ditampilkan</p>');
        return;
    }
    
    // Format month labels (YYYY-MM to MMM YYYY)
    var formattedLabels = labels.map(function(month) {
        var parts = month.split('-');
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return months[parseInt(parts[1]) - 1] + ' ' + parts[0];
    });
    
    var ctx = document.getElementById('monthlyChart').getContext('2d');
    var monthlyChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: formattedLabels,
            datasets: [{
                label: 'Laptop Masuk',
                data: data,
                backgroundColor: 'rgba(140, 16, 7, 0.2)',
                borderColor: 'rgba(140, 16, 7, 1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgba(140, 16, 7, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' Laptop';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
