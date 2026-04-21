<?php ob_start(); ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Detail Laptop</h3>
        <div class="card-tools ms-auto">
            <a href="<?= BASE_PATH ?>/admin/laptops/<?= $laptop['id'] ?>/edit" class="btn btn-sm btn-warning me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <button class="btn btn-sm btn-primary me-2" onclick="shareLaptop(<?= $laptop['id'] ?>)">
                <i class="fas fa-share-alt"></i> Share
            </button>
            <a href="<?= BASE_PATH ?>/admin/laptops" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="mb-3" style="color: var(--sidebar-dark); font-weight: 600;"><i class="fas fa-info-circle me-2"></i>Informasi Umum</h6>
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Tanggal Input</th>
                        <td>: <?= $laptop['input_date'] ? date('d M Y', strtotime($laptop['input_date'])) : '-' ?></td>
                    </tr>
                    <tr>
                        <th>Klien</th>
                        <td>: <?= htmlspecialchars($client['name'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Merk Laptop</th>
                        <td>: <?= htmlspecialchars($brand['name'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Model Laptop</th>
                        <td>: <?= htmlspecialchars($model['name'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Nomor Seri</th>
                        <td>: <code><?= htmlspecialchars($laptop['serial_number'] ?? '-') ?></code></td>
                    </tr>
                </table>
            </div>
            
            <div class="col-md-6">
                <h6 class="mb-3" style="color: var(--sidebar-dark); font-weight: 600;"><i class="fas fa-envelope me-2"></i>Informasi Akun</h6>
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Email</th>
                        <td>: <?= htmlspecialchars($laptop['email'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Password</th>
                        <td>: <?= htmlspecialchars($laptop['password'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>PIN</th>
                        <td>: <?= htmlspecialchars($laptop['pin'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Email Verifikasi</th>
                        <td>: <?= htmlspecialchars($laptop['email_verification'] ?? '-') ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <hr>
        
        <div class="row">
            <div class="col-md-6">
                <h6 class="mb-3" style="color: var(--sidebar-dark); font-weight: 600;"><i class="fab fa-windows me-2"></i>Lisensi Windows</h6>
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Lisensi</th>
                        <td>: <?= htmlspecialchars($laptop['windows_license'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Tipe</th>
                        <td>: <span class="badge badge-primary"><?= htmlspecialchars($laptop['windows_license_type'] ?? '-') ?></span></td>
                    </tr>
                </table>
            </div>
            
            <div class="col-md-6">
                <h6 class="mb-3" style="color: var(--sidebar-dark); font-weight: 600;"><i class="fas fa-file-word me-2"></i>Lisensi Office</h6>
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Lisensi</th>
                        <td>: <?= htmlspecialchars($laptop['office_license'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Tipe</th>
                        <td>: <?= htmlspecialchars($officeType['name'] ?? '-') ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <hr>
        
        <div class="row">
            <div class="col-md-6">
                <h6 class="mb-3" style="color: var(--sidebar-dark); font-weight: 600;"><i class="fas fa-tools me-2"></i>Teknisi</h6>
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Nama</th>
                        <td>: <?= htmlspecialchars($technician['name'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>: <?= htmlspecialchars($technician['email'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>: <?= htmlspecialchars($technician['phone'] ?? '-') ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <?php if (!empty($laptop['notes'])): ?>
        <hr>
        <div class="row">
            <div class="col-md-12">
                <h6 class="mb-3" style="color: var(--sidebar-dark); font-weight: 600;"><i class="fas fa-sticky-note me-2"></i>Catatan</h6>
                <div class="alert alert-light border">
                    <?= nl2br(htmlspecialchars($laptop['notes'] ?? '')) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <div class="card-footer">
        <a href="<?= BASE_PATH ?>/admin/laptops" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="<?= BASE_PATH ?>/admin/laptops/<?= $laptop['id'] ?>/edit" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>
        <button class="btn btn-primary" onclick="shareLaptop(<?= $laptop['id'] ?>)">
            <i class="fas fa-share-alt"></i> Share
        </button>
    </div>
</div>

<style>
@media print {
    .sidebar, .navbar, .card-header .btn, .card-footer, .no-print {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .card-header {
        border-bottom: 2px solid #333 !important;
    }
}
</style>

<script>
function shareLaptop(id) {
    // Get share token from data attribute or use ID as fallback
    var shareToken = '<?= $laptop['share_token'] ?>';
    var shareEnabled = <?= $laptop['share_enabled'] ? 'true' : 'false' ?>;
    var publicUrl = window.location.origin + '/public/laptops/' + shareToken;
    
    Swal.fire({
        title: 'Share Laptop',
        html: `
            <div class="text-center mb-3">
                <div class="alert alert-${shareEnabled ? 'success' : 'warning'} mb-3">
                    <i class="fas fa-${shareEnabled ? 'check-circle' : 'exclamation-circle'}"></i>
                    Share Link ${shareEnabled ? 'AKTIF' : 'NONAKTIF'}
                </div>
                <p>Link publik untuk laptop ini:</p>
                <div class="input-group">
                    <input type="text" class="form-control text-center" value="${publicUrl}" id="shareLink" readonly>
                    <div class="input-group-append">
                        <button class="btn btn-outline-primary" onclick="copyLink()">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                </div>
                <div id="qrcode" class="mt-3 d-flex justify-content-center"></div>
                ${!shareEnabled ? '<p class="text-warning mt-2 small"><i class="fas fa-exclamation-triangle"></i> Aktifkan share link terlebih dahulu untuk bisa diakses</p>' : ''}
            </div>
        `,
        showConfirmButton: true,
        confirmButtonText: 'Tutup',
        width: '500px'
    }).then(() => {
        document.getElementById('qrcode').innerHTML = '';
    });

    setTimeout(function() {
        if (typeof QRCode !== 'undefined') {
            new QRCode(document.getElementById('qrcode'), {
                text: publicUrl,
                width: 128,
                height: 128
            });
        }
    }, 100);
}

function copyLink() {
    var copyText = document.getElementById('shareLink');
    copyText.select();
    document.execCommand('copy');
    
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Link berhasil dicopy',
        timer: 2000,
        showConfirmButton: false
    });
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
