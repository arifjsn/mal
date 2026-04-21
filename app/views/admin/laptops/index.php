<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list me-2"></i>Daftar Laptop</h3>
        <div class="card-tools">
            <a href="<?= BASE_PATH ?>/admin/laptops/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Laptop
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter Section -->
        <div class="card mb-3" style="background: linear-gradient(135deg, rgba(140,16,7,0.05) 0%, rgba(62,7,3,0.02) 100%); border: 1px solid rgba(140,16,7,0.2);">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-6 col-md-3 mb-3">
                        <label for="filterTanggal" class="form-label"><i class="fas fa-calendar-alt me-1"></i>Tanggal</label>
                        <input type="date" class="form-control form-control-sm" id="filterTanggal">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 mb-3">
                        <label for="filterKlien" class="form-label"><i class="fas fa-user me-1"></i>Klien</label>
                        <select class="selectpicker form-control form-control-sm" id="filterKlien" data-live-search="true" title="Semua Klien">
                            <option value="">Semua Klien</option>
                            <?php
                            if (!empty($laptops) && is_array($laptops)) {
                                $clients = array_unique(array_column($laptops, 'client_name'));
                                sort($clients);
                                foreach ($clients as $client) {
                                    if (!empty($client)) {
                                        echo '<option value="' . htmlspecialchars($client ?? '') . '">' . htmlspecialchars($client ?? '') . '</option>';
                                    }
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 mb-3">
                        <label for="filterMerk" class="form-label"><i class="fas fa-tag me-1"></i>Merk</label>
                        <select class="selectpicker form-control form-control-sm" id="filterMerk" data-live-search="true" title="Semua Merk">
                            <option value="">Semua Merk</option>
                            <?php
                            if (!empty($laptops) && is_array($laptops)) {
                                $brands = array_unique(array_column($laptops, 'brand_name'));
                                sort($brands);
                                foreach ($brands as $brand) {
                                    if (!empty($brand)) {
                                        echo '<option value="' . htmlspecialchars($brand ?? '') . '">' . htmlspecialchars($brand ?? '') . '</option>';
                                    }
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 mb-3">
                        <label for="filterTeknisi" class="form-label"><i class="fas fa-tools me-1"></i>Teknisi</label>
                        <select class="selectpicker form-control form-control-sm" id="filterTeknisi" data-live-search="true" title="Semua Teknisi">
                            <option value="">Semua Teknisi</option>
                            <?php
                            if (!empty($laptops) && is_array($laptops)) {
                                $technicians = array_unique(array_column($laptops, 'technician_name'));
                                sort($technicians);
                                foreach ($technicians as $technician) {
                                    if (!empty($technician)) {
                                        echo '<option value="' . htmlspecialchars($technician ?? '') . '">' . htmlspecialchars($technician ?? '') . '</option>';
                                    }
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-primary" onclick="applyFilters()">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            <button class="btn btn-secondary" onclick="resetFilters()">
                                <i class="fas fa-redo"></i> Reset
                            </button>
                        </div>
                        <span id="filterInfo" class="ms-2 text-muted" style="font-size: 0.75rem;"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped datatable" id="laptopsTable">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Tanggal</th>
                        <th>Klien</th>
                        <th>Merk</th>
                        <th>Model</th>
                        <th>Seri</th>
                        <th>Windows</th>
                        <th>Office</th>
                        <th>Teknisi</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>

<script>
// Initialize DataTables with server-side processing
jQuery(document).ready(function($) {
    // Initialize filter selectpickers
    $('#filterKlien, #filterMerk, #filterTeknisi').each(function() {
        var $select = $(this);
        if (!$select.hasClass('selectpicker-initialized')) {
            $select.selectpicker({
                noneSelectedText: 'Pilih...',
                liveSearch: true,
                liveSearchPlaceholder: 'Cari...',
                style: 'btn-light',
                size: 'auto'
            });
            $select.addClass('selectpicker-initialized');
        }
    });
    
    // Initialize DataTables with server-side processing
    var table = $('#laptopsTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: '<?= BASE_PATH ?>' + '/admin/laptops/data',
            type: 'GET',
            data: function(d) {
                // Add filter parameters
                d.input_date = $('#filterTanggal').val();
                d.client_id = $('#filterKlien').val();
                d.merk = $('#filterMerk').val();
                d.teknisi = $('#filterTeknisi').val();
            }
        },
        columns: [
            { data: 'no' },
            { data: 'input_date' },
            { data: 'client_name' },
            { data: 'brand_name' },
            { data: 'model_name' },
            { data: 'serial_number' },
            { data: 'windows_license_type' },
            { data: 'office_type_name' },
            { data: 'technician_name' },
            { data: 'actions', orderable: false }
        ],
        columnDefs: [
            { responsivePriority: 1, targets: 0 }, // No - always visible
            { responsivePriority: 2, targets: 2 }, // Klien - always visible
            { responsivePriority: 3, targets: 9 }, // Aksi - always visible
            { responsivePriority: 4, targets: 5 }, // Seri - visible on small
            { responsivePriority: 5, targets: [1, 6, 7] }, // Tanggal, Windows, Office - visible on medium
            { responsivePriority: 6, targets: [3, 4, 8] } // Merk, Model, Teknisi - visible on large
        ],
        pageLength: 10,
        order: [[1, 'desc']],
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
    
    // Filter by date
    $('#filterTanggal').on('change', function() {
        table.draw();
    });
    
    // Filter by client
    $('#filterKlien').on('change', function() {
        table.draw();
    });
    
    // Filter by brand
    $('#filterMerk').on('change', function() {
        table.draw();
    });
    
    // Filter by technician
    $('#filterTeknisi').on('change', function() {
        table.draw();
    });
});

function confirmDelete(url, itemName) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: itemName + ' akan dihapus secara permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        // Reload table data
                        $('#laptopsTable').DataTable().ajax.reload();
                        
                        // Show toast
                        Toast.fire({
                            icon: 'success',
                            title: itemName + ' berhasil dihapus'
                        });
                    }
                },
                error: function() {
                    Toast.fire({
                        icon: 'error',
                        title: 'Gagal menghapus data'
                    });
                }
            });
        }
    });
}

function shareLaptop(id) {
    Swal.fire({
        title: 'Generating Secure Link...',
        text: 'Mohon tunggu...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Generate token via AJAX
    $.ajax({
        url: '<?= BASE_PATH ?>' + '/admin/api/laptops/' + id + '/share-token',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                var publicUrl = window.location.origin + (typeof BASE_PATH !== 'undefined' ? BASE_PATH : '') + '/public/laptops/' + response.token;

                Swal.fire({
                    title: 'Share Laptop',
                    html: `
                        <div class="text-center mb-3">
                            <p class="text-success"><strong>✓ Link Permanen</strong></p>
                            <p class="text-muted">Link ini tidak akan kadaluarsa</p>
                            <p>Link publik untuk laptop ini:</p>
                            <div class="input-group">
                                <input type="text" class="form-control text-center" value="${publicUrl}" id="shareLink" readonly>
                                <button class="btn btn-outline-primary" onclick="copyLink()">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </div>
                            <div id="qrcode" class="mt-3 d-flex justify-content-center"></div>
                            <div class="alert alert-info mt-3 mb-0" style="font-size: 12px;">
                                <i class="fas fa-info-circle"></i> Link ini permanen dan dapat dibagikan kapan saja
                            </div>
                        </div>
                    `,
                    showConfirmButton: true,
                    confirmButtonText: 'Tutup',
                    width: '600px'
                }).then(() => {
                    document.getElementById('qrcode').innerHTML = '';
                });

                setTimeout(function() {
                    if (typeof QRCode !== 'undefined') {
                        new QRCode(document.getElementById('qrcode'), {
                            text: publicUrl,
                            width: 150,
                            height: 150
                        });
                    }
                }, 200);
            } else {
                Swal.fire('Error!', 'Gagal membuat link share', 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Terjadi kesalahan saat membuat link', 'error');
        }
    });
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
