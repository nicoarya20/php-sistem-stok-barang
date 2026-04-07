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

$page_title = 'Login';
ob_start(); // ← HARUS ADA sebelum HTML
?>

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-box-seam text-primary" style="font-size: 3rem;"></i>
                        <h3 class="mt-3"><?= APP_NAME ?></h3>
                        <p class="text-muted">Silakan login ke akun Anda</p>
                    </div>

                    <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="<?= htmlspecialchars($email ?? '') ?>" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    </form>

                    <div class="mt-4 p-3 bg-light rounded">
                        <small class="text-muted">
                            <strong>Demo Accounts:</strong><br>
                            Admin: admin@gudang.com / admin123<br>
                            Karyawan: karyawan@gudang.com / karyawan123<br>
                            Owner: owner@gudang.com / owner123
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean(); // ← pasangan ob_start() di atas
include __DIR__ . '/../layouts/auth.php';
?>