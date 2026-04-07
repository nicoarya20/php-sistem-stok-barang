<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak | <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <style>
        .error-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f8f9fc 0%, #eaecf4 100%);
            padding: 2rem;
        }
        .error-card {
            text-align: center;
            max-width: 480px;
            animation: fadeInUp 0.5s ease-out;
        }
        .error-icon {
            font-size: 5rem;
            background: var(--gradient-danger);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }
        .error-code {
            font-size: 4rem;
            font-weight: 800;
            color: var(--gray-900);
            line-height: 1;
        }
        .error-message {
            color: var(--gray-600);
            font-size: 1.1rem;
            margin: 1rem 0 2rem;
        }
    </style>
</head>
<body>
<div class="error-page">
    <div class="error-card">
        <div class="error-icon"><i class="bi bi-shield-x"></i></div>
        <div class="error-code">403</div>
        <h3 class="mt-3">Akses Ditolak</h3>
        <p class="error-message">Anda tidak memiliki izin untuk mengakses halaman ini. Silakan hubungi administrator jika Anda merasa ini adalah kesalahan.</p>
        <a href="<?= APP_URL ?>/views/auth/login.php" class="btn btn-primary btn-lg">
            <i class="bi bi-box-arrow-left me-1"></i> Kembali ke Login
        </a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
