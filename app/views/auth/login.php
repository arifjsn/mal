<!DOCTYPE html>
<html lang="id" data-bs-theme="light" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - MAL</title>

    <!-- Favicon -->
    <?php
    $baseUrl = (defined('BASE_PATH') ? BASE_PATH : '') . '/public/assets/favicon/';
    ?>
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $baseUrl ?>apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $baseUrl ?>favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $baseUrl ?>favicon-16x16.png">
    <link rel="manifest" href="<?= $baseUrl ?>site.webmanifest">
    <link rel="shortcut icon" href="<?= $baseUrl ?>favicon.ico">
    <link rel="icon" type="image/x-icon" href="<?= $baseUrl ?>favicon.ico">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- AdminLTE v4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc7/dist/css/adminlte.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --sidebar-dark: #3E0703;
            --sidebar-medium: #660B05;
            --sidebar-light: #8C1007;
            --sidebar-accent: #FFF0C4;
        }
        
        .login-page {
            background: #EAE9E9;
            min-height: 100vh;
        }
        
        .login-logo a {
            font-size: 2.5rem;
            font-weight: 300;
            color: var(--sidebar-accent);
            text-decoration: none;
        }
        
        .login-logo b {
            font-weight: 700;
        }
        
        .card {
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.3);
            border-radius: 0.5rem;
        }
        
        .card-header {
            background: linear-gradient(90deg, var(--sidebar-medium) 0%, var(--sidebar-dark) 100%);
            border-bottom: 2px solid var(--sidebar-light);
            color: var(--sidebar-accent);
            font-weight: 600;
            text-align: center;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .login-box-msg {
            color: #6c757d;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }
        
        .form-control {
            border: 1px solid var(--sidebar-light);
            border-radius: 0.375rem;
        }
        
        .form-control:focus {
            border-color: var(--sidebar-light);
            box-shadow: 0 0 0 0.25rem rgba(140,16,7,0.25);
        }
        
        .input-group-text {
            background: linear-gradient(135deg, rgba(140,16,7,0.1) 0%, rgba(62,7,3,0.05) 100%);
            border: 1px solid var(--sidebar-light);
            color: var(--sidebar-dark);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%) !important;
            border-color: var(--sidebar-light) !important;
            color: var(--sidebar-accent) !important;
            font-weight: 600;
            padding: 0.5rem 1rem;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--sidebar-medium) 0%, var(--sidebar-light) 100%) !important;
            border-color: var(--sidebar-accent) !important;
            color: #fff !important;
        }
        
        .form-check-input:checked {
            background-color: var(--sidebar-light);
            border-color: var(--sidebar-light);
        }
        
        .text-muted {
            color: #6c757d !important;
        }
    </style>
</head>
<body class="login-page">
<div class="login-box">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Login</h4>
        </div>
        <div class="card-body">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= $_SESSION['error'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="<?= (defined('BASE_PATH') ? BASE_PATH : '') ?>/login" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username atau Email</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username atau email" required autofocus>
                        <span class="input-group-text">
                            <i class="fas fa-user"></i>
                        </span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                            <label class="form-check-label" for="remember">
                                Ingat Saya
                            </label>
                        </div>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-sign-in-alt"></i> Masuk
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE v4 -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc7/dist/js/adminlte.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
<?php if (isset($_SESSION['error'])): ?>
Swal.fire({
    icon: 'error',
    title: 'Login Gagal!',
    text: '<?= $_SESSION['error'] ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php unset($_SESSION['error']); ?>
<?php endif; ?>
</script>
</body>
</html>
