<?php
require_once __DIR__ . '/../../index.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $user = currentUser();
    if ($user['role'] === 'admin') {
        header("Location: http://localhost/gudang-app/views/admin/dashboard.php");
        exit;
    } elseif ($user['role'] === 'karyawan') {
        header("Location: http://localhost/gudang-app/views/karyawan/dashboard.php");
        exit;
    } elseif ($user['role'] === 'owner') {
        header("Location: http://localhost/gudang-app/views/owner/dashboard.php");
        exit;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi';
    } else {
        $userModel = new User();
        $user = $userModel->login($email, $password);

        if ($user) {
            setFlash('success', 'Selamat datang, ' . $user['nama']);

            if ($user['role'] === 'admin') {
                header("Location: http://localhost/gudang-app/views/admin/dashboard.php");
                exit;
            } elseif ($user['role'] === 'karyawan') {
                header("Location: http://localhost/gudang-app/views/karyawan/dashboard.php");
                exit;
            } elseif ($user['role'] === 'owner') {
                header("Location: http://localhost/gudang-app/views/owner/dashboard.php");
                exit;
            }
        } else {
            $error = 'Email atau password salah';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <style>
        .auth-page {
            min-height: 100vh;
            display: flex;
        }
        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 50%, #1a1a3e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }
        .auth-left::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
            animation: authFloat 15s ease-in-out infinite;
        }
        @keyframes authFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }
        .auth-left-content {
            position: relative;
            z-index: 1;
            color: white;
            text-align: center;
            max-width: 450px;
        }
        .auth-left-content .brand-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }
        .auth-left-content h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
        }
        .auth-left-content p {
            font-size: 1.05rem;
            opacity: 0.85;
            line-height: 1.7;
        }
        .auth-features {
            display: flex;
            gap: 1.5rem;
            margin-top: 2rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .auth-feature {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            opacity: 0.8;
        }
        .auth-feature i {
            font-size: 1.1rem;
        }
        .auth-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: var(--light);
        }
        .auth-form-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            animation: fadeInUp 0.5s ease-out;
        }
        .auth-form-card h3 {
            font-weight: 700;
            color: var(--gray-900);
        }
        .auth-form-card .subtitle {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
        .demo-accounts {
            margin-top: 1.5rem;
            padding: 1rem;
            background: var(--gray-100);
            border-radius: 8px;
            font-size: 0.8rem;
            color: var(--gray-700);
        }
        .demo-accounts summary {
            cursor: pointer;
            font-weight: 600;
            color: var(--primary);
            user-select: none;
        }
        .demo-accounts summary:hover {
            color: var(--primary-dark);
        }
        .demo-accounts .demo-list {
            margin-top: 0.5rem;
            line-height: 1.8;
        }
        @media (max-width: 767.98px) {
            .auth-page {
                flex-direction: column;
            }
            .auth-left {
                padding: 2rem 1.5rem;
                min-height: 200px;
            }
            .auth-left-content h2 {
                font-size: 1.5rem;
            }
            .auth-features {
                display: none;
            }
            .auth-right {
                padding: 1.5rem;
            }
            .auth-form-card {
                padding: 1.5rem;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
<div class="auth-page">
    <!-- Left: Branding -->
    <div class="auth-left">
        <div class="auth-left-content">
            <div class="brand-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <h2><?= APP_NAME ?></h2>
            <p>Kelola stok barang dengan mudah, cepat, dan terstruktur. Pantau semua aktivitas gudang dari satu tempat.</p>
            <div class="auth-features">
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i> Multi-Role Access</div>
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i> Real-time Stock</div>
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i> Laporan Lengkap</div>
            </div>
        </div>
    </div>

    <!-- Right: Login Form -->
    <div class="auth-right">
        <div class="auth-form-card">
            <div class="text-center mb-4">
                <i class="bi bi-person-circle text-primary" style="font-size: 3rem;"></i>
                <h3 class="mt-3">Selamat Datang</h3>
                <p class="subtitle">Silakan login ke akun Anda</p>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-circle me-1"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= htmlspecialchars($email ?? '') ?>" required autofocus
                               placeholder="nama@contoh.com">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required
                               placeholder="Masukkan password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
            </form>

            <details class="demo-accounts">
                <summary><i class="bi bi-info-circle me-1"></i> Demo Accounts</summary>
                <div class="demo-list">
                    <div><strong>Admin:</strong> admin@gudang.com / admin123</div>
                    <div><strong>Karyawan:</strong> karyawan@gudang.com / karyawan123</div>
                    <div><strong>Owner:</strong> owner@gudang.com / owner123</div>
                </div>
            </details>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
