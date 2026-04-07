<?php
require_once __DIR__ . '/../../index.php';
requireRole('owner');

$barangModel = new Barang();
$stokMasukModel = new StokMasuk();
$stokKeluarModel = new StokKeluar();

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

$barangList = $barangModel->getAll();
$stokMasukRange = $stokMasukModel->getByDateRange($start_date, $end_date);
$stokKeluarRange = $stokKeluarModel->getByDateRange($start_date, $end_date);

$page_title = 'Laporan Stok';
ob_start();
?>

<div class="container">
    <div class="page-title animate-fadeInUp">
        <i class="bi bi-box"></i> Laporan Stok Barang
    </div>

    <div class="filter-bar animate-fadeInUp" style="animation-delay: 0.1s;">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-funnel"></i> Filter Tanggal</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="<?= htmlspecialchars($start_date) ?>">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="<?= htmlspecialchars($end_date) ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-wrapper animate-fadeInUp" style="animation-delay: 0.2s;">
        <div class="card-header gradient bg-primary">
            <h5 class="mb-0">Stok Barang Saat Ini</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Total Masuk</th>
                        <th>Total Keluar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($barangList as $b):
                        $totalMasuk = $stokMasukModel->getTotalByBarang($b['id']);
                        $totalKeluar = $stokKeluarModel->getTotalByBarang($b['id']);
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                        <td><strong><?= $b['stok'] ?></strong></td>
                        <td><?= htmlspecialchars($b['satuan']) ?></td>
                        <td><span class="text-success">+<?= $totalMasuk ?></span></td>
                        <td><span class="text-danger">-<?= $totalKeluar ?></span></td>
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

    <div class="row stagger-children">
        <div class="col-md-6">
            <div class="stat-card bg-success">
                <div class="stat-label">Stok Masuk (Periode)</div>
                <div class="stat-value"><?= array_sum(array_column($stokMasukRange, 'jumlah')) ?></div>
                <p class="mb-0" style="opacity: 0.9; margin-top: 0.5rem;"><?= count($stokMasukRange) ?> transaksi</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card bg-warning">
                <div class="stat-label">Stok Keluar (Periode)</div>
                <div class="stat-value"><?= array_sum(array_column($stokKeluarRange, 'jumlah')) ?></div>
                <p class="mb-0" style="opacity: 0.9; margin-top: 0.5rem;"><?= count($stokKeluarRange) ?> transaksi</p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>