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
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-speedometer2"></i> Dashboard Owner</h2>
            <p class="text-muted">Selamat datang, <?= htmlspecialchars(currentUser()['nama']) ?></p>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Barang</h5>
                    <p class="card-text display-4"><?= count($barangList) ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Stok Masuk</h5>
                    <p class="card-text display-4"><?= $totalStokMasuk ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Total Stok Keluar</h5>
                    <p class="card-text display-4"><?= $totalStokKeluar ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Stok Saat Ini</h5>
                    <p class="card-text display-4"><?= array_sum(array_column($barangList, 'stok')) ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Ringkasan Stok Barang</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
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
                    <a href="laporan-stok.php" class="btn btn-sm btn-primary">Lihat Laporan Lengkap</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>