<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

$barangModel = new Barang();
$stokMasukModel = new StokMasuk();
$stokKeluarModel = new StokKeluar();
$permintaanModel = new Permintaan();

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

$barangList = $barangModel->getAll();
$stokMasukRange = $stokMasukModel->getByDateRange($start_date, $end_date);
$stokKeluarRange = $stokKeluarModel->getByDateRange($start_date, $end_date);

$page_title = 'Laporan';
ob_start();
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-file-earmark-text"></i> Laporan</h2>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Filter Tanggal</h5>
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
    
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Stok Masuk</h5>
                </div>
                <div class="card-body">
                    <p>Total: <strong><?= count($stokMasukRange) ?></strong> transaksi</p>
                    <p>Jumlah: <strong><?= array_sum(array_column($stokMasukRange, 'jumlah')) ?></strong> unit</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Stok Keluar</h5>
                </div>
                <div class="card-body">
                    <p>Total: <strong><?= count($stokKeluarRange) ?></strong> transaksi</p>
                    <p>Jumlah: <strong><?= array_sum(array_column($stokKeluarRange, 'jumlah')) ?></strong> unit</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Laporan Stok Barang</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Stok Saat Ini</th>
                            <th>Satuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($barangList as $b): ?>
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
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Riwayat Transaksi (<?= formatDate($start_date) ?> - <?= formatDate($end_date) ?>)</h5>
        </div>
        <div class="card-body">
            <h6 class="text-success">Stok Masuk</h6>
            <div class="table-responsive mb-4">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stokMasukRange)): ?>
                        <tr><td colspan="4" class="text-center">Tidak ada data</td></tr>
                        <?php else: ?>
                        <?php foreach ($stokMasukRange as $sm): ?>
                        <tr>
                            <td><?= formatDate($sm['tanggal']) ?></td>
                            <td><?= htmlspecialchars($sm['nama_barang']) ?></td>
                            <td><?= $sm['jumlah'] ?></td>
                            <td><?= htmlspecialchars($sm['keterangan'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <h6 class="text-warning">Stok Keluar</h6>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stokKeluarRange)): ?>
                        <tr><td colspan="4" class="text-center">Tidak ada data</td></tr>
                        <?php else: ?>
                        <?php foreach ($stokKeluarRange as $sk): ?>
                        <tr>
                            <td><?= formatDate($sk['tanggal']) ?></td>
                            <td><?= htmlspecialchars($sk['nama_barang']) ?></td>
                            <td><?= $sk['jumlah'] ?></td>
                            <td><?= htmlspecialchars($sk['keterangan'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>