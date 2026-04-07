<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6 text-center">
                <div class="card shadow mt-5">
                    <div class="card-body p-5">
                        <i class="bi bi-shield-x text-danger" style="font-size: 5rem;"></i>
                        <h1 class="mt-3">403</h1>
                        <h3>Akses Ditolak</h3>
                        <p class="text-muted">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
                        <a href="<?= APP_URL ?>/views/auth/logout.php" class="btn btn-primary">
                            <i class="bi bi-box-arrow-left"></i> Kembali ke Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>