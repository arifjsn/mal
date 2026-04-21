<?php ob_start(); ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><i class="fas fa-database me-2"></i>Backup & Restore Database</h3>
        <div class="ms-auto">
            <button type="button" class="btn btn-info btn-sm me-2" data-bs-toggle="modal" data-bs-target="#infoModal">
                <i class="fas fa-info-circle"></i> Info
            </button>
            <a href="<?= BASE_PATH ?>/admin/backup/create" class="btn btn-primary btn-sm">
                <i class="fas fa-download"></i> Backup Sekarang
            </a>
        </div>
    </div>
    <div class="card-body">

        <!-- Backup List -->
        <h5 class="mb-3"><i class="fas fa-list me-2"></i>Daftar Backup</h5>
        
        <?php if (empty($backups)): ?>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> Belum ada backup yang tersedia.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable" id="backupTable">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Filename</th>
                        <th>Ukuran</th>
                        <th>Tanggal Backup</th>
                        <th width="250">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($backups as $backup):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <i class="fas fa-database text-primary"></i>
                            <?= htmlspecialchars($backup['filename'] ?? "") ?>
                        </td>
                        <td><?= number_format($backup['size'] / 1024, 2) ?> KB</td>
                        <td><?= date('d M Y H:i:s', $backup['created']) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_PATH ?>/admin/backup/download/<?= urlencode($backup['filename']) ?>"
                                   class="btn btn-info"
                                   title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                <button class="btn btn-success"
                                        onclick="confirmRestore('<?= htmlspecialchars($backup['filename'] ?? "") ?>')"
                                        title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                                <button class="btn btn-danger"
                                        onclick="confirmDelete('<?= htmlspecialchars($backup['filename'] ?? "") ?>')"
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Auto Backup Schedule Info -->
        <div class="row">
            <div class="col-md-6">
                <div class="alert alert-warning">
                    <h6><i class="fab fa-windows"></i> Windows Task Scheduler (Laragon)</h6>
                    <p class="mb-2 small">Untuk server lokal (Laragon) di Windows:</p>
                    <code class="d-block p-2 bg-dark text-white rounded small">
                        schtasks /Create /TN "MAL Database Backup" /TR "php C:\laragon\www\mal\database\backup-auto.php" /SC DAILY /ST 00:00
                    </code>
                    <p class="mb-0 mt-2 small text-muted">
                        Atau: Task Scheduler → Create Basic Task → "MAL Database Backup" → Daily → 12:00 AM →
                        Program: <code>C:\laragon\bin\php\php-8.1.x\php.exe</code> → Arguments: <code>C:\laragon\www\mal\database\backup-auto.php</code>
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-info">
                    <h6><i class="fas fa-server"></i> cPanel Cron Job (Hosting)</h6>
                    <p class="mb-2 small">Untuk hosting cPanel/Linux:</p>
                    <code class="d-block p-2 bg-dark text-white rounded small">
                        0 0 * * * php /home/jasanetc/mal.jasanet.co.id/database/backup-auto.php
                    </code>
                    <p class="mb-0 mt-2 small text-muted">
                        Atau: cPanel → Cron Jobs → Add New Cron Job →
                        Common Settings: <code>Once per day (00:00)</code> →
                        Command: <code>php /home/jasanetc/mal.jasanet.co.id/database/backup-auto.php</code>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="alert alert-success">
            <h6><i class="fas fa-check-circle"></i> Backup Otomatis Sudah Berjalan?</h6>
            <p class="mb-2 small">
                Setelah setup, backup akan otomatis dibuat setiap hari jam 12:00 malam.
                File backup akan tersimpan di folder <code>/database/backups/</code>
            </p>
            <ul class="small mb-0">
                <li>✅ Backup otomatis: <code>mal_backup_auto_YYYY-MM-DD_HHMMSS.sql</code></li>
                <li>✅ Backup manual: <code>mal_backup_YYYY-MM-DD_HHMMSS.sql</code></li>
                <li>✅ Auto-delete backup lama (> 30 hari)</li>
                <li>✅ Log file: <code>/database/backups/backup-log.txt</code></li>
            </ul>
        </div>
    </div>
</div>

<script>
// Wait for jQuery to be available, then initialize DataTables
function initBackupTable() {
    if (typeof jQuery === 'undefined') {
        setTimeout(initBackupTable, 50);
        return;
    }
    
    jQuery(document).ready(function($) {
        // Check if DataTables already initialized
        if ($.fn.DataTable.isDataTable('#backupTable')) {
            return; // Already initialized
        }
        
        $('#backupTable').DataTable({
            pageLength: 10,
            order: [[3, 'desc']], // Sort by date descending
            language: {
                processing: '<div class="skeleton-loader"><div class="skeleton-spinner"></div><div class="skeleton-text"></div><div class="skeleton-text"></div><div class="skeleton-text"></div></div>',
                search: "<i class='fas fa-search'></i> Cari:",
                lengthMenu: "Tampilkan _MENU_",
                info: "_START_-_END_ dari _TOTAL_",
                infoEmpty: "0-0 dari 0",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Tidak ada data",
                paginate: {
                    first: "&laquo;",
                    last: "&raquo;",
                    next: "&rsaquo;",
                    previous: "&lsaquo;"
                }
            }
        });
    });
}

// Start initialization
initBackupTable();

function confirmRestore(filename) {
    Swal.fire({
        title: 'Yakin ingin restore?',
        text: 'Semua data akan diganti dengan data dari backup ini!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Restore!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Use query string instead of route parameter for better filename handling
            window.location.href = '/admin/backup/restore?file=' + encodeURIComponent(filename);
        }
    });
}

function confirmDelete(filename) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Backup ini akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Use query string instead of route parameter for better filename handling
            window.location.href = '/admin/backup/delete?file=' + encodeURIComponent(filename);
        }
    });
}
</script>

<!-- Info Modal -->
<div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(90deg, var(--sidebar-medium) 0%, var(--sidebar-dark) 100%);">
                <h5 class="modal-title text-white" id="infoModalLabel">
                    <i class="fas fa-database"></i> ℹ️ Info Backup & Restore
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="mb-0">
                    <li class="mb-2">Backup otomatis dilakukan setiap jam <strong>12:00 malam</strong></li>
                    <li class="mb-2">Backup manual dapat dilakukan kapan saja</li>
                    <li class="mb-2">Restore akan mengganti semua data dengan data dari backup</li>
                    <li class="mb-0">Disarankan untuk backup sebelum melakukan restore</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
