<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Data Laptop' ?> - MAL</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.0/css/responsive.bootstrap5.min.css">

    <style>
        :root {
            --maroon-dark: #3E0703;
            --maroon-medium: #660B05;
            --maroon-light: #8C1007;
            --cream: #FFF0C4;
        }
        
        body {
            background-color: #f8f9fa;
            padding-top: 70px;
            padding-bottom: 80px;
        }
        @media (max-width: 767.98px) {
            body {
                padding-bottom: 100px;
            }
            .app-footer {
                padding: 0.75rem 0 !important;
            }
            .app-footer strong {
                font-size: 0.875rem !important;
            }
        }
        .navbar {
            background: linear-gradient(90deg, var(--maroon-dark) 0%, var(--maroon-medium) 100%) !important;
            box-shadow: 0 2px 8px rgba(62,7,3,0.3);
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--cream) !important;
        }
        .navbar-brand:hover {
            color: #fff !important;
        }
        .navbar-dark .navbar-nav .nav-link {
            color: rgba(255,240,196,0.85);
        }
        .navbar-dark .navbar-nav .nav-link:hover {
            color: var(--cream);
        }
        .card {
            border: none;
            box-shadow: 0 0 20px rgba(62,7,3,0.1);
            border-radius: 12px;
            border-top: 3px solid var(--maroon-light);
        }
        .card-header {
            background: linear-gradient(90deg, var(--maroon-medium) 0%, var(--maroon-dark) 100%);
            color: var(--cream);
            border-bottom: 2px solid var(--maroon-light);
            font-weight: 600;
            border-radius: 12px 12px 0 0 !important;
        }
        .table thead th {
            background: linear-gradient(90deg, rgba(140,16,7,0.1) 0%, rgba(62,7,3,0.05) 100%);
            color: var(--maroon-dark);
            font-weight: 600;
            border-bottom: 2px solid var(--maroon-light);
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(140,16,7,0.02);
        }
        .table-striped tbody tr:hover {
            background-color: rgba(140,16,7,0.05);
        }
        .badge-windows {
            background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon-medium) 100%);
            color: var(--cream);
        }
        .btn-info {
            background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon-medium) 100%);
            border-color: var(--maroon-light);
            color: var(--cream);
        }
        .btn-info:hover {
            background: linear-gradient(135deg, var(--maroon-medium) 0%, var(--maroon-dark) 100%);
            border-color: var(--maroon-dark);
            color: #fff;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon-medium) 100%) !important;
            color: var(--cream) !important;
            border-color: var(--maroon-dark);
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: linear-gradient(135deg, var(--maroon-medium) 0%, var(--maroon-dark) 100%) !important;
            color: var(--cream) !important;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= BASE_PATH ?>/public/laptops">
                <i class="fas fa-laptop"></i> MAL - Data Laptop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_PATH ?>/login">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Data Laptop</h5>
                        <span class="badge" style="background: var(--maroon-light); color: var(--cream);"><?= count($laptops) ?> Unit</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped datatable" id="laptopsTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Klien</th>
                                        <th>Merk</th>
                                        <th>Model</th>
                                        <th>Serial Number</th>
                                        <th>Windows</th>
                                        <th>Office</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($laptops as $laptop):
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($laptop['client_name'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($laptop['brand_name'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($laptop['model_name'] ?? '-') ?></td>
                                        <td><code><?= htmlspecialchars($laptop['serial_number'] ?? '-') ?></code></td>
                                        <td><span class="badge badge-windows"><?= htmlspecialchars($laptop['windows_license_type'] ?? '-') ?></span></td>
                                        <td><?= htmlspecialchars($laptop['office_type_name'] ?? '-') ?></td>
                                        <td>
                                            <?php if ($laptop['share_enabled'] && $laptop['share_token']): ?>
                                                <a href="<?= BASE_PATH ?>/public/laptops/<?= $laptop['id'] ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">Tidak tersedia</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="app-footer fixed-bottom" style="background: linear-gradient(90deg, var(--maroon-dark) 0%, var(--maroon-medium) 100%); color: var(--cream); border-top: 3px solid var(--maroon-light); padding: 1rem 0; box-shadow: 0 -2px 10px rgba(62,7,3,0.3);">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <strong style="font-size: 1rem;">MAL</strong>
                    <span class="d-none d-sm-inline ms-2">v1.0</span>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <strong style="font-size: 1rem;">Copyright © <?= date('Y') ?>&nbsp;
                        <a href="#" style="color: var(--cream); text-decoration: none;">MAL</a>
                    </strong>
                    <span class="ms-2">All rights reserved.</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <!-- Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.0/js/responsive.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#laptopsTable').DataTable({
            responsive: true,
            pageLength: 10,
            language: {
                search: "🔍 Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    first: "«",
                    last: "»",
                    next: "›",
                    previous: "‹"
                }
            }
        });
    });
    </script>
</body>
</html>
