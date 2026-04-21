<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="card-title mb-0"><i class="fas fa-link me-2"></i>Manajemen Share Link Laptop</h3>
            </div>
            <div class="col-md-6">
                <div class="card-tools d-flex justify-content-end">
                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#infoModal">
                        <i class="fas fa-info-circle"></i> Info
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">

        <!-- Share Links List -->
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable" id="shareLinksTable">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Klien</th>
                        <th>Merk</th>
                        <th>Model</th>
                        <th>Serial Number</th>
                        <th>Status</th>
                        <th>Share Link</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Wait for jQuery to be available, then initialize DataTables
function initShareLinksTable() {
    if (typeof jQuery === 'undefined') {
        setTimeout(initShareLinksTable, 50);
        return;
    }
    
    jQuery(document).ready(function($) {
        var table = $('#shareLinksTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: '<?= BASE_PATH ?>/admin/share-links/data',
                type: 'GET'
            },
            columns: [
                { data: 'no' },
                { data: 'client_name' },
                { data: 'brand_name' },
                { data: 'model_name' },
                { data: 'serial_number' },
                { data: 'status' },
                { data: 'share_link' },
                { data: 'actions', orderable: false }
            ],
            columnDefs: [
                { responsivePriority: 1, targets: 0 }, // No
                { responsivePriority: 2, targets: 1 }, // Klien
                { responsivePriority: 3, targets: 7 }, // Aksi
                { responsivePriority: 4, targets: 4 }, // Serial
                { responsivePriority: 5, targets: 5 }, // Status
                { responsivePriority: 6, targets: [2, 3] }, // Merk, Model
                { responsivePriority: 7, targets: 6 } // Share Link
            ],
            pageLength: 10,
            language: {
                processing: '<div class="skeleton-loader"><div class="skeleton-spinner"></div><div class="skeleton-text"></div><div class="skeleton-text"></div><div class="skeleton-text"></div></div>',
                search: "<i class='fas fa-search'></i> Cari:",
                lengthMenu: "Tampilkan _MENU_",
                info: "_START_-_END_ dari _TOTAL_",
                paginate: {
                    first: "&laquo;",
                    last: "&raquo;",
                    next: "&rsaquo;",
                    previous: "&lsaquo;"
                }
            }
        });
        
        // Handle toggle button with AJAX
        $(document).on('click', '.toggle-share-link', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var laptopId = $(this).data('id');
            
            $.ajax({
                url: url,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Reload table to show updated status and link
                        table.ajax.reload();
                        
                        // Show toast
                        Toast.fire({
                            icon: 'success',
                            title: response.message
                        });
                    } else {
                        Toast.fire({
                            icon: 'error',
                            title: 'Gagal mengubah status'
                        });
                    }
                },
                error: function() {
                    Toast.fire({
                        icon: 'error',
                        title: 'Terjadi kesalahan'
                    });
                }
            });
        });
    });
}

// Start initialization
initShareLinksTable();

function copyShareUrl(laptopId) {
    var copyText = document.getElementById('share-url-' + laptopId);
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

<!-- Info Modal -->
<div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(90deg, var(--sidebar-medium) 0%, var(--sidebar-dark) 100%);">
                <h5 class="modal-title text-white" id="infoModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Informasi Share Link
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="mb-0">
                    <li class="mb-2">Share link bersifat <strong>permanen</strong> dan tidak akan berubah</li>
                    <li class="mb-2">Link dapat diakses tanpa login oleh siapa saja</li>
                    <li class="mb-2">Gunakan toggle untuk mengaktifkan/nonaktifkan share link</li>
                    <li class="mb-0">Reset link akan membuat URL baru (link lama tidak bisa dipakai lagi)</li>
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
