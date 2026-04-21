<?php ob_start(); ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Detail Laptop</h3>
        <div class="card-tools ms-auto">
            <?php if ($laptop['share_enabled'] && $laptop['share_token']): ?>
                <button type="button" class="btn btn-info btn-sm me-2" onclick="showShareLink()">
                    <i class="fas fa-qrcode"></i> QR Code
                </button>
                <a href="<?= BASE_PATH ?>/public/laptops/<?= $laptop['share_token'] ?>" class="btn btn-success btn-sm me-2" target="_blank">
                    <i class="fas fa-link"></i> Link Publik
                </a>
            <?php endif; ?>
            <a href="<?= BASE_PATH ?>/user/laptops" class="btn btn-secondary btn-sm">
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
</div>

<!-- Share Link Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(90deg, var(--sidebar-medium) 0%, var(--sidebar-dark) 100%);">
                <h5 class="modal-title text-white">
                    <i class="fas fa-qrcode me-2"></i><i class="fas fa-link"></i> Share Link
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="text-muted mb-3">Scan QR code atau gunakan link di bawah ini</p>
                <div id="qrcode" class="d-flex justify-content-center mb-3"></div>
                <div class="input-group">
                    <input type="text" class="form-control text-center" id="shareLink" readonly value="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] ?>/public/laptops/<?= $laptop['share_token'] ?>">
                    <button class="btn btn-outline-primary" type="button" onclick="copyShareLink()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <p class="small text-muted mt-2 mb-0">Link ini permanen dan tidak akan kadaluarsa</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
function showShareLink() {
    $('#shareModal').modal('show');
    
    // Generate QR code
    setTimeout(function() {
        $('#qrcode').html('');
        var shareUrl = '<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] ?>/public/laptops/<?= $laptop['share_token'] ?>';
        new QRCode(document.getElementById('qrcode'), {
            text: shareUrl,
            width: 200,
            height: 200
        });
    }, 300);
}

function copyShareLink() {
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
require __DIR__ . '/../layouts/main.php';
?>
