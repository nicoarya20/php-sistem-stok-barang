<?php
require_once __DIR__ . '/../../index.php';
requireAuth();
$user = currentUser();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - ' : '' ?><?= APP_NAME ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<!-- ═══════════════════════════════════════════
     SIDEBAR
     ═══════════════════════════════════════════ -->
<aside class="sidebar" id="sidebar">
    <!-- Brand -->
    <div class="sidebar-brand">
        <a href="<?= APP_URL ?>/views/<?= $user['role'] === 'admin' ? 'admin' : ($user['role'] === 'karyawan' ? 'karyawan' : 'owner') ?>/dashboard.php">
            <i class="bi bi-box-seam"></i>
            <span class="brand-text"><?= APP_NAME ?></span>
        </a>
    </div>

    <!-- User Info -->
    <div class="sidebar-user">
        <div class="sidebar-user-avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
        <div class="sidebar-user-info">
            <div class="sidebar-user-name"><?= htmlspecialchars($user['nama']) ?></div>
            <div class="sidebar-user-role">
                <?php if ($user['role'] === 'admin'): ?>
                    <span class="badge bg-primary">Admin Gudang</span>
                <?php elseif ($user['role'] === 'karyawan'): ?>
                    <span class="badge bg-info">Karyawan</span>
                <?php else: ?>
                    <span class="badge bg-success">Owner</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <?php if ($user['role'] === 'admin'): ?>
            <a href="<?= APP_URL ?>/views/admin/dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= APP_URL ?>/views/admin/barang.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'barang.php' ? 'active' : '' ?>">
                <i class="bi bi-box"></i>
                <span>Manajemen Barang</span>
            </a>
            <a href="<?= APP_URL ?>/views/admin/stok-masuk.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'stok-masuk') !== false ? 'active' : '' ?>">
                <i class="bi bi-arrow-down-circle"></i>
                <span>Stok Masuk</span>
            </a>
            <a href="<?= APP_URL ?>/views/admin/stok-keluar.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'stok-keluar') !== false ? 'active' : '' ?>">
                <i class="bi bi-arrow-up-circle"></i>
                <span>Stok Keluar</span>
            </a>
            <a href="<?= APP_URL ?>/views/admin/permintaan.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'permintaan.php' ? 'active' : '' ?>">
                <i class="bi bi-cart-check"></i>
                <span>Permintaan</span>
            </a>
            <a href="<?= APP_URL ?>/views/admin/laporan.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'laporan.php' ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-text"></i>
                <span>Laporan</span>
            </a>

        <?php elseif ($user['role'] === 'karyawan'): ?>
            <a href="<?= APP_URL ?>/views/karyawan/dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= APP_URL ?>/views/karyawan/stok.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'stok.php' ? 'active' : '' ?>">
                <i class="bi bi-box"></i>
                <span>Stok Barang</span>
            </a>
            <a href="<?= APP_URL ?>/views/karyawan/permintaan.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'permintaan.php' ? 'active' : '' ?>">
                <i class="bi bi-cart-plus"></i>
                <span>Permintaan Saya</span>
            </a>

        <?php elseif ($user['role'] === 'owner'): ?>
            <a href="<?= APP_URL ?>/views/owner/dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= APP_URL ?>/views/owner/laporan-stok.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'laporan-stok') !== false ? 'active' : '' ?>">
                <i class="bi bi-box"></i>
                <span>Laporan Stok</span>
            </a>
            <a href="<?= APP_URL ?>/views/owner/laporan-transaksi.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'laporan-transaksi') !== false ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-text"></i>
                <span>Laporan Transaksi</span>
            </a>
        <?php endif; ?>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <a href="<?= APP_URL ?>/views/auth/logout.php" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<!-- ═══════════════════════════════════════════
     MAIN CONTENT WRAPPER
     ═══════════════════════════════════════════ -->
<div class="content-wrapper" id="content-wrapper">

    <!-- Top Navbar -->
    <header class="top-navbar">
        <button class="btn sidebar-toggle" id="sidebarToggle" type="button">
            <i class="bi bi-list"></i>
        </button>

        <div class="ms-auto d-flex align-items-center gap-3">
            <!-- User Dropdown -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="user-avatar-sm me-2"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
                    <div class="d-none d-md-block text-start">
                        <div class="fw-semibold text-dark"><?= htmlspecialchars($user['nama']) ?></div>
                        <small class="text-muted" style="font-size:0.75rem;"><?= htmlspecialchars($user['email']) ?></small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-semibold"><?= htmlspecialchars($user['nama']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($user['email']) ?></small>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?= APP_URL ?>/views/<?= $user['role'] === 'admin' ? 'admin' : ($user['role'] === 'karyawan' ? 'karyawan' : 'owner') ?>/dashboard.php">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="<?= APP_URL ?>/views/auth/logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="main-content">
        <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
            <?php if ($flash['type'] === 'success'): ?>
                <i class="bi bi-check-circle me-1"></i>
            <?php else: ?>
                <i class="bi bi-exclamation-circle me-1"></i>
            <?php endif; ?>
            <?= htmlspecialchars($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="footer text-center text-muted py-3">
        <small>&copy; <?= date('Y') ?> <?= APP_NAME ?>. All rights reserved.</small>
    </footer>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<!-- Custom JS -->
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<?php if (isset($scripts)) echo $scripts; ?>

</body>
</html>
