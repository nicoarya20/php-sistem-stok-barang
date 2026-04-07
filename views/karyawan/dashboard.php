<?php
require_once __DIR__ . '/../../index.php';
requireRole('karyawan');

$barangModel = new Barang();
$permintaanModel = new Permintaan();
$barangList = $barangModel->getAll();
$sayaPermintaan = $permintaanModel->getByUserId(currentUser()['id']);

$page_title = 'Dashboard';
ob_start();
?>

<div class="container">
    <div class="page-title animate-fadeInUp">
        <i class="bi bi-speedometer2"></i> Dashboard Karyawan
    </div>
    <p class="text-muted animate-fadeInUp" style="animation-delay: 0.1s; margin-bottom: 1.5rem;">Selamat datang, <?= htmlspecialchars(currentUser()['nama']) ?></p>

    <div class="row mb-4 stagger-children">
        <div class="col-md-4">
            <div class="stat-card bg-info">
                <div class="stat-label">Total Barang</div>
                <div class="stat-value"><?= count($barangList) ?></div>
                <i class="bi bi-box stat-icon"></i>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card bg-warning">
                <div class="stat-label">Permintaan Pending</div>
                <div class="stat-value"><?= $permintaanModel->countByStatus('pending') ?></div>
                <i class="bi bi-clock-history stat-icon"></i>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card bg-success">
                <div class="stat-label">Permintaan Disetujui</div>
                <div class="stat-value"><?= $permintaanModel->countByStatus('disetujui') ?></div>
                <i class="bi bi-check-circle stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="row animate-fadeInUp" style="animation-delay: 0.4s;">
        <div class="col-md-12">
            <div class="table-wrapper">
                <div class="card-header">
                    <h5 class="mb-0">Permintaan Saya</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($sayaPermintaan)): ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h5>Belum ada permintaan</h5>
                                        <p>Anda belum membuat permintaan barang apapun</p>
                                    </div>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach (array_slice($sayaPermintaan, 0, 5) as $p): ?>
                            <tr>
                                <td><?= formatDate($p['tanggal']) ?></td>
                                <td><?= htmlspecialchars($p['nama_barang']) ?></td>
                                <td><?= $p['jumlah'] ?> <?= htmlspecialchars($p['satuan']) ?></td>
                                <td>
                                    <?php if ($p['status'] === 'pending'): ?>
                                    <span class="badge bg-warning">Pending</span>
                                    <?php elseif ($p['status'] === 'disetujui'): ?>
                                    <span class="badge bg-success">Disetujui</span>
                                    <?php else: ?>
                                    <span class="badge bg-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="permintaan.php" class="btn btn-primary btn-lg">
                <i class="bi bi-list-ul"></i> Lihat Semua Permintaan
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>