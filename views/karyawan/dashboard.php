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
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-speedometer2"></i> Dashboard Karyawan</h2>
            <p class="text-muted">Selamat datang, <?= htmlspecialchars(currentUser()['nama']) ?></p>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Total Barang</h5>
                    <p class="card-text display-4"><?= count($barangList) ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Permintaan Pending</h5>
                    <p class="card-text display-4"><?= $permintaanModel->countByStatus('pending') ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Permintaan Disetujui</h5>
                    <p class="card-text display-4"><?= $permintaanModel->countByStatus('disetujui') ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Permintaan Saya</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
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
                                <tr><td colspan="4" class="text-center">Belum ada permintaan</td></tr>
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
                    <a href="permintaan.php" class="btn btn-sm btn-primary">Lihat Semua Permintaan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>