<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    
    <!-- Favicon -->
    <?php
    $baseUrl = '/public/assets/favicon/';
    ?>
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $baseUrl ?>apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $baseUrl ?>favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $baseUrl ?>favicon-16x16.png">
    <link rel="manifest" href="<?= $baseUrl ?>site.webmanifest">
    <link rel="shortcut icon" href="<?= $baseUrl ?>favicon.ico">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --maroon-dark: #3E0703;
            --maroon-medium: #660B05;
            --maroon-light: #8C1007;
            --cream: #FFF0C4;
        }
        
        body {
            background: linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon-medium) 50%, var(--maroon-light) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .error-container {
            text-align: center;
            padding: 2rem;
        }
        .error-code {
            font-size: 120px;
            font-weight: bold;
            color: var(--cream);
            text-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        .error-message {
            font-size: 24px;
            margin-bottom: 30px;
            color: rgba(255,255,255,0.9);
        }
        .btn-light {
            background: var(--cream);
            border-color: var(--cream);
            color: var(--maroon-dark);
            font-weight: 600;
            padding: 0.75rem 2rem;
        }
        .btn-light:hover {
            background: #fff;
            border-color: #fff;
            color: var(--maroon-dark);
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">404</div>
        <div class="error-message">Halaman tidak ditemukan</div>
        <a href="<?= defined('BASE_PATH') ? BASE_PATH : '' ?>/mal" class="btn btn-light btn-lg">Kembali ke Home</a>
    </div>
</body>
</html>
