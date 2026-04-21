<?php ob_start(); ?>

<style>
    .uppercase-input {
        text-transform: uppercase;
    }
</style>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <a href="<?= BASE_PATH ?>/admin/laptops" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
            <button type="button" class="btn btn-sm btn-info ms-2" data-bs-toggle="modal" data-bs-target="#tutorialModal">
                <i class="fas fa-question-circle"></i> Tutorial
            </button>
        </div>
    </div>
    <div class="card-body">
        <form action="<?= BASE_PATH ?>/admin/laptops" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="input_date" class="form-label">Tanggal Input <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="input_date" name="input_date" value="<?= $inputDate ?? date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="client_id" class="form-label">Klien <span class="text-danger">*</span></label>
                    <select class="selectpicker" id="client_id" name="client_id" data-live-search="true" required title="Pilih Klien">
                        <?php foreach ($clients as $client): ?>
                            <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['name'] ?? '') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="brand_id" class="form-label">Merk Laptop <span class="text-danger">*</span></label>
                    <select class="selectpicker" id="brand_id" name="brand_id" data-live-search="true" required title="Pilih Merk">
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= $brand['id'] ?>"><?= htmlspecialchars($brand['name'] ?? '') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="model_id" class="form-label">Model Laptop <span class="text-danger">*</span></label>
                    <select class="selectpicker" id="model_id" name="model_id" data-live-search="true" required disabled title="Pilih Merk Terlebih Dahulu">
                    </select>
                    <small class="text-muted">Pilih merk laptop untuk melihat model yang tersedia</small>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="serial_number" class="form-label">Serial Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control uppercase-input" id="serial_number" name="serial_number" placeholder="Contoh: PF123456" required>
                </div>
            </div>

            <hr class="my-4">
            <h5><i class="fas fa-envelope me-2"></i>Informasi Akun</h5>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Contoh: lenovo-pf123456@outlook.com">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="text" class="form-control" id="password" name="password" placeholder="Masukkan password akun">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="pin" class="form-label">PIN</label>
                    <input type="text" class="form-control" id="pin" name="pin" placeholder="Contoh: 1234">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email_verification" class="form-label">Email Verifikasi</label>
                    <input type="text" class="form-control" id="email_verification" name="email_verification" placeholder="Contoh: arifjasanet@gmail.com">
                </div>
            </div>

            <hr class="my-4">
            <h5><i class="fas fa-id-card me-2"></i>Lisensi</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="windows_license" class="form-label">Lisensi Windows</label>
                    <input type="text" class="form-control uppercase-input" id="windows_license" name="windows_license" maxlength="50" placeholder="Contoh: XXXXX-XXXXX-XXXXX-XXXXX-XXXXX">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="windows_license_type" class="form-label">Tipe Lisensi Windows</label>
                    <select class="selectpicker" id="windows_license_type" name="windows_license_type" data-live-search="true" title="Pilih Tipe Windows">
                        <option value="Home">Home</option>
                        <option value="Pro" selected>Pro</option>
                        <option value="Education">Education</option>
                        <option value="Enterprise">Enterprise</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="office_license" class="form-label">Lisensi Office</label>
                    <input type="text" class="form-control uppercase-input" id="office_license" name="office_license" maxlength="50" placeholder="Contoh: XXXXX-XXXXX-XXXXX-XXXXX-XXXXX">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="office_type_id" class="form-label">Tipe Lisensi Office</label>
                    <select class="selectpicker" id="office_type_id" name="office_type_id" data-live-search="true" title="Pilih Tipe Office (Opsional)">
                        <option value="">Pilih Tipe Office</option>
                        <?php foreach ($officeTypes as $officeType): ?>
                            <option value="<?= $officeType['id'] ?>"><?= htmlspecialchars($officeType['name'] ?? '') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="technician_id" class="form-label">Teknisi <span class="text-danger">*</span></label>
                    <select class="selectpicker" id="technician_id" name="technician_id" data-live-search="true" required title="Pilih Teknisi">
                        <?php foreach ($technicians as $technician): ?>
                            <option value="<?= $technician['id'] ?>"><?= htmlspecialchars($technician['name'] ?? '') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <hr class="my-4">
            <h5><i class="fas fa-sticky-note me-2"></i>Catatan</h5>
            <div class="mb-3">
                <label for="notes" class="form-label">Catatan</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="<?= BASE_PATH ?>/admin/laptops" class="btn btn-secondary ml-2">Batal</a>
            </div>
        </form>
    </div>
</div>

<!-- Tutorial Modal -->
<div class="modal fade" id="tutorialModal" tabindex="-1" aria-labelledby="tutorialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #8C1007 0%, #660B05 100%);">
                <h5 class="modal-title text-white" id="tutorialModalLabel">
                    <i class="fas fa-book-open me-2"></i>Tutorial Pengisian Data Laptop
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Silakan isi data laptop sesuai panduan yang ada.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function initBrandModelHandler() {
    if (typeof jQuery === 'undefined') {
        setTimeout(initBrandModelHandler, 50);
        return;
    }
    
    jQuery(function($) {
        // Automatic uppercase conversion
        $('.uppercase-input').on('input', function() {
            this.value = this.value.toUpperCase();
        });

        // Prevent multiple event attachments
        $('#brand_id').off('change').on('change', function() {
            var brandId = $(this).val();
            if (!brandId) {
                $('#model_id').selectpicker('destroy').empty().append('<option value="">Pilih Model</option>').prop('disabled', true).selectpicker('refresh');
                return;
            }
            
            $('#model_id').prop('disabled', true).html('<option value="">Loading...</option>').selectpicker('refresh');
            
            $.ajax({
                url: '<?= BASE_PATH ?>/admin/api/models/brand/' + brandId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    var options = '<option value="">Pilih Model</option>';
                    if (data && data.length > 0) {
                        $.each(data, function(i, item) {
                            options += '<option value="' + item.id + '">' + item.name + '</option>';
                        });
                    }
                    // Overwrite HTML and re-initialize selectpicker once
                    $('#model_id').html(options).prop('disabled', false).selectpicker('destroy').selectpicker();
                },
                error: function() {
                    $('#model_id').html('<option value="">Error loading</option>').prop('disabled', true).selectpicker('destroy').selectpicker();
                }
            });
        });
    });
}

// Ensure initialization runs
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBrandModelHandler);
} else {
    initBrandModelHandler();
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>
