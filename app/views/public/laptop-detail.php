<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Detail Laptop' ?> - MAL</title>

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= BASE_PATH ?>/public/assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE_PATH ?>/public/assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= BASE_PATH ?>/public/assets/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= BASE_PATH ?>/public/assets/favicon/site.webmanifest">
    <link rel="shortcut icon" href="<?= BASE_PATH ?>/public/assets/favicon/favicon.ico">
    <link rel="icon" type="image/x-icon" href="<?= BASE_PATH ?>/public/assets/favicon/favicon.ico">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
        .table th {
            width: 200px;
            font-weight: 600;
            background: linear-gradient(90deg, rgba(140,16,7,0.1) 0%, rgba(62,7,3,0.05) 100%);
            color: var(--maroon-dark);
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(140,16,7,0.02);
        }
        .badge-windows {
            background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon-medium) 100%);
            color: var(--cream);
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon-medium) 100%);
            border-color: var(--maroon-light);
            color: var(--cream);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--maroon-medium) 0%, var(--maroon-dark) 100%);
            border-color: var(--maroon-dark);
            color: #fff;
        }
        .text-primary {
            color: var(--maroon-dark) !important;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= BASE_PATH ?>/public/laptops">
                <i class="fas fa-laptop"></i> MAL - Detail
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
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Detail Laptop</h5>
                        <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#qrModal">
                            <i class="fas fa-qrcode me-1"></i> Lihat QR Code
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3"><i class="fas fa-info-circle me-2"></i>Informasi Umum</h6>
                                <table class="table table-borderless table-striped">
                                    <tr>
                                        <th>Tanggal Input</th>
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
                                        <th>Serial Number</th>
                                        <td>: <code><?= htmlspecialchars($laptop['serial_number'] ?? '-') ?></code></td>
                                    </tr>
                                    <tr>
                                        <th>Teknisi</th>
                                        <td>: <?= htmlspecialchars($technician['name'] ?? '-') ?></td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3"><i class="fas fa-envelope me-2"></i>Informasi Akun</h6>
                                <table class="table table-borderless table-striped">
                                    <tr>
                                        <th style="width: 150px;">Email</th>
                                        <td>: <?= htmlspecialchars($laptop['email'] ?? '-') ?></td>
                                    </tr>
                                    <tr>
                                        <th>Password</th>
                                        <td>: <code><?= htmlspecialchars($laptop['password'] ?? '-') ?></code></td>
                                    </tr>
                                    <tr>
                                        <th>PIN</th>
                                        <td>: <code><?= htmlspecialchars($laptop['pin'] ?? '-') ?></code></td>
                                    </tr>
                                    <tr>
                                        <th>Email Verifikasi</th>
                                        <td>: <?= htmlspecialchars($laptop['email_verification'] ?? '-') ?></td>
                                    </tr>
                                </table>

                                <h6 class="text-primary mt-4 mb-3"><i class="fas fa-id-card me-2"></i>Lisensi</h6>
                                <table class="table table-borderless table-striped">
                                    <tr>
                                        <th style="width: 150px;">Windows</th>
                                        <td>: <?= htmlspecialchars($laptop['windows_license'] ?? '-') ?> 
                                            <span class="badge badge-windows"><?= htmlspecialchars($laptop['windows_license_type'] ?? '-') ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Office</th>
                                        <td>: <?= htmlspecialchars($laptop['office_license'] ?? '-') ?> 
                                            <span class="badge badge-windows"><?= htmlspecialchars($officeType['name'] ?? '-') ?></span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <?php if (!empty($laptop['notes'])): ?>
                        <hr style="border-color: var(--maroon-light);">
                        <div class="mt-3">
                            <h6 class="text-primary"><i class="fas fa-sticky-note me-2"></i>Catatan</h6>
                            <p><?= nl2br(htmlspecialchars($laptop['notes'] ?? '')) ?></p>
                        </div>
                        <?php endif; ?>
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

    <!-- QR Modal -->
    <div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon-medium) 100%); color: var(--cream);">
                    <h5 class="modal-title" id="qrModalLabel"><i class="fas fa-qrcode me-2"></i>QR Code Share</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="qrcode-container" class="d-flex justify-content-center mb-3"></div>
                    <p class="small text-muted mb-3">Scan untuk melihat detail laptop ini</p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-primary" onclick="downloadQR()">
                            <i class="fas fa-download me-1"></i> Download Gambar QR
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- QR Code Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof QRCode === 'undefined') {
                console.error('QRCode library not loaded!');
                document.getElementById('qrcode-container').innerHTML = '<div class="alert alert-danger small">Gagal memuat sistem QR.</div>';
                return;
            }

            // Generate QR Code
            var currentUrl = window.location.href;
            var qrcode = new QRCode(document.getElementById("qrcode-container"), {
                text: currentUrl,
                width: 200,
                height: 200,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });

            window.downloadQR = function() {
                const container = document.getElementById('qrcode-container');
                const canvas = container.querySelector('canvas');
                if (!canvas) return;
                
                canvas.toBlob((blob) => {
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.download = 'QR_Laptop_<?= $laptop['serial_number'] ?>.png';
                    link.href = url;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    URL.revokeObjectURL(url);
                }, 'image/png');
            };
        });
    </script>
</body>
</html>
