<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak - MAL</title>
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= BASE_PATH ?>/public/assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE_PATH ?>/public/assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= BASE_PATH ?>/public/assets/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= BASE_PATH ?>/public/assets/favicon/site.webmanifest">
    <link rel="shortcut icon" href="<?= BASE_PATH ?>/public/assets/favicon/favicon.ico">
    <link rel="icon" type="image/x-icon" href="<?= BASE_PATH ?>/public/assets/favicon/favicon.ico">
    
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
            font-family: 'Source Sans Pro', sans-serif;
        }
        
        .error-container {
            text-align: center;
            background: rgba(255,255,255,0.95);
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(62,7,3,0.4);
            max-width: 550px;
            width: 90%;
            border: 3px solid var(--maroon-light);
        }
        
        .error-icon {
            font-size: 100px;
            margin-bottom: 20px;
            color: var(--maroon-dark);
        }
        
        .error-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 15px;
            color: var(--maroon-dark);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .error-message {
            font-size: 18px;
            margin-bottom: 30px;
            color: #555;
            line-height: 1.6;
        }
        
        .info-box {
            background: linear-gradient(135deg, rgba(140,16,7,0.05) 0%, rgba(62,7,3,0.02) 100%);
            border: 2px solid var(--maroon-light);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
        }
        
        .info-box h6 {
            color: var(--maroon-dark);
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .info-box ul {
            margin: 0;
            padding-left: 20px;
            color: #666;
        }
        
        .info-box li {
            margin-bottom: 8px;
            line-height: 1.5;
        }
        
        .btn-home {
            background: linear-gradient(135deg, var(--maroon-light) 0%, var(--maroon-medium) 100%);
            color: var(--cream);
            padding: 14px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s;
            display: inline-block;
            border: 2px solid var(--maroon-light);
            box-shadow: 0 4px 15px rgba(140,16,7,0.3);
        }
        
        .btn-home:hover {
            background: linear-gradient(135deg, var(--maroon-medium) 0%, var(--maroon-dark) 100%);
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(140,16,7,0.4);
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon"><i class="fas fa-lock"></i></div>
        <div class="error-title">Akses Ditolak</div>
        <div class="error-message">
            <?php if (isset($_SESSION['error'])): ?>
                <?= $_SESSION['error'] ?>
                <?php unset($_SESSION['error']); ?>
            <?php else: ?>
                Link tidak valid atau sudah dinonaktifkan
            <?php endif; ?>
        </div>
        
        <div class="info-box">
            <h6><i class="fas fa-exclamation-triangle me-2"></i>Penyebab:</h6>
            <ul>
                <li>Link share belum diaktifkan</li>
                <li>Link sudah direset</li>
                <li>Token tidak valid</li>
            </ul>
        </div>
        
        <a href="<?= BASE_PATH ?>/login" class="btn-home">
            <i class="fas fa-sign-in-alt"></i> Login
        </a>
    </div>
</body>
</html>
