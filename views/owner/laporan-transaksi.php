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
    <div class="page-title animate-fadeInUp">
        <i class="bi bi-file-earmark-text"></i> Laporan Transaksi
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

    <div class="row mb-4 stagger-children">
        <div class="col-md-4">
            <div class="stat-card bg-success">
                <div class="stat-label">Total Stok Masuk</div>
                <div class="stat-value"><?= array_sum(array_column($stokMasukRange, 'jumlah')) ?></div>
                <p class="mb-0" style="opacity: 0.9;"><?= count($stokMasukRange) ?> transaksi</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-warning">
                <div class="stat-label">Total Stok Keluar</div>
                <div class="stat-value"><?= array_sum(array_column($stokKeluarRange, 'jumlah')) ?></div>
                <p class="mb-0" style="opacity: 0.9;"><?= count($stokKeluarRange) ?> transaksi</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-info">
                <div class="stat-label">Total Permintaan</div>
                <div class="stat-value"><?= count($permintaanList) ?></div>
                <p class="mb-0" style="opacity: 0.9;"><?= $permintaanModel->countByStatus('disetujui') ?> disetujui</p>
            </div>
        </div>
    </div>

    <div class="table-wrapper animate-fadeInUp" style="animation-delay: 0.4s;">
        <div class="card-header gradient bg-success">
            <h5 class="mb-0">Riwayat Stok Masuk</h5>
        </div>
        <div class="card-body">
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
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <h5>Tidak ada data</h5>
                                <p>Tidak ada stok masuk pada periode yang dipilih</p>
                            </div>
                        </td>
                    </tr>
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

    <div class="table-wrapper animate-fadeInUp" style="animation-delay: 0.5s;">
        <div class="card-header gradient bg-warning">
            <h5 class="mb-0">Riwayat Stok Keluar</h5>
        </div>
        <div class="card-body">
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
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <h5>Tidak ada data</h5>
                                <p>Tidak ada stok keluar pada periode yang dipilih</p>
                            </div>
                        </td>
                    </tr>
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

    <div class="table-wrapper animate-fadeInUp" style="animation-delay: 0.6s;">
        <div class="card-header gradient bg-info">
            <h5 class="mb-0">Riwayat Permintaan</h5>
        </div>
        <div class="card-body">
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
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <h5>Tidak ada data</h5>
                                <p>Belum ada permintaan barang</p>
                            </div>
                        </td>
                    </tr>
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

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>