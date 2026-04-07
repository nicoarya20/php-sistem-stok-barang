<?php
require_once __DIR__ . '/../../index.php';
requireRole('owner');

$barangModel = new Barang();
$stokMasukModel = new StokMasuk();
$stokKeluarModel = new StokKeluar();
$permintaanModel = new Permintaan();

$barangList = $barangModel->getAll();
$totalStokMasuk = array_sum(array_column($stokMasukModel->getAll(), 'jumlah'));
$totalStokKeluar = array_sum(array_column($stokKeluarModel->getAll(), 'jumlah'));

$page_title = 'Dashboard Owner';
ob_start();
?>

<div class="container">
    <div class="page-title animate-fadeInUp">
        <i class="bi bi-speedometer2"></i> Dashboard Owner
    </div>
    <p class="text-muted animate-fadeInUp" style="animation-delay: 0.1s; margin-bottom: 1.5rem;">Selamat datang, <?= htmlspecialchars(currentUser()['nama']) ?></p>

    <div class="row mb-4 stagger-children">
        <div class="col-md-3">
            <div class="stat-card bg-primary">
                <div class="stat-label">Total Barang</div>
                <div class="stat-value"><?= count($barangList) ?></div>
                <i class="bi bi-box stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-success">
                <div class="stat-label">Total Stok Masuk</div>
                <div class="stat-value"><?= $totalStokMasuk ?></div>
                <i class="bi bi-arrow-down-circle stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-warning">
                <div class="stat-label">Total Stok Keluar</div>
                <div class="stat-value"><?= $totalStokKeluar ?></div>
                <i class="bi bi-arrow-up-circle stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-info">
                <div class="stat-label">Stok Saat Ini</div>
                <div class="stat-value"><?= array_sum(array_column($barangList, 'stok')) ?></div>
                <i class="bi bi-clipboard-data stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="row animate-fadeInUp" style="animation-delay: 0.4s;">
        <div class="col-md-12">
            <div class="table-wrapper">
                <div class="card-header">
                    <h5 class="mb-0">Ringkasan Stok Barang</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Stok</th>
                                <th>Satuan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($barangList, 0, 10) as $b): ?>
                            <tr>
                                <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                                <td><?= $b['stok'] ?></td>
                                <td><?= htmlspecialchars($b['satuan']) ?></td>
                                <td>
                                    <?php if ($b['stok'] <= 5): ?>
                                    <span class="badge bg-danger">Kritis</span>
                                    <?php elseif ($b['stok'] <= 10): ?>
                                    <span class="badge bg-warning">Rendah</span>
                                    <?php else: ?>
                                    <span class="badge bg-success">Aman</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="laporan-stok.php" class="btn btn-primary btn-lg">
                <i class="bi bi-file-earmark-text"></i> Lihat Laporan Lengkap
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>