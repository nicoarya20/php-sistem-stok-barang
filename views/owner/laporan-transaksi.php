<?php
require_once __DIR__ . '/../../index.php';
requireRole('owner');

$stokMasukModel = new StokMasuk();
$stokKeluarModel = new StokKeluar();
$permintaanModel = new Permintaan();

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

$stokMasukRange = $stokMasukModel->getByDateRange($start_date, $end_date);
$stokKeluarRange = $stokKeluarModel->getByDateRange($start_date, $end_date);
$permintaanList = $permintaanModel->getAll();

$page_title = 'Laporan Transaksi';
ob_start();
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-file-earmark-text"></i> Laporan Transaksi</h2>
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
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Stok Masuk</h5>
                    <p class="card-text display-4"><?= array_sum(array_column($stokMasukRange, 'jumlah')) ?></p>
                    <small><?= count($stokMasukRange) ?> transaksi</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Total Stok Keluar</h5>
                    <p class="card-text display-4"><?= array_sum(array_column($stokKeluarRange, 'jumlah')) ?></p>
                    <small><?= count($stokKeluarRange) ?> transaksi</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Total Permintaan</h5>
                    <p class="card-text display-4"><?= count($permintaanList) ?></p>
                    <small><?= $permintaanModel->countByStatus('disetujui') ?> disetujui</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Riwayat Stok Masuk</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stokMasukRange)): ?>
                        <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
                        <?php else: ?>
                        <?php $no = 1; foreach ($stokMasukRange as $sm): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= formatDate($sm['tanggal']) ?></td>
                            <td><?= htmlspecialchars($sm['nama_barang']) ?></td>
                            <td><span class="badge bg-success">+<?= $sm['jumlah'] ?> <?= htmlspecialchars($sm['satuan']) ?></span></td>
                            <td><?= htmlspecialchars($sm['keterangan'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Riwayat Stok Keluar</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stokKeluarRange)): ?>
                        <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
                        <?php else: ?>
                        <?php $no = 1; foreach ($stokKeluarRange as $sk): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= formatDate($sk['tanggal']) ?></td>
                            <td><?= htmlspecialchars($sk['nama_barang']) ?></td>
                            <td><span class="badge bg-warning">-<?= $sk['jumlah'] ?> <?= htmlspecialchars($sk['satuan']) ?></span></td>
                            <td><?= htmlspecialchars($sk['keterangan'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Riwayat Permintaan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Peminta</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($permintaanList)): ?>
                        <tr><td colspan="6" class="text-center">Tidak ada data</td></tr>
                        <?php else: ?>
                        <?php $no = 1; foreach ($permintaanList as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= formatDate($p['tanggal']) ?></td>
                            <td><?= htmlspecialchars($p['nama_user']) ?></td>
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
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>