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
            <h2 class="page-title animate-fadeInDown"><i class="bi bi-file-earmark-text"></i> Laporan</h2>
        </div>
    </div>

    <div class="filter-bar animate-fadeInUp">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="<?= htmlspecialchars($start_date) ?>">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="<?= htmlspecialchars($end_date) ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan</button>
            </div>
        </form>
    </div>

    <div class="row mb-4 stagger-children">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header gradient bg-success">
                    <h5 class="mb-0"><i class="bi bi-box-arrow-in-right me-2"></i>Stok Masuk</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">Total: <strong><?= count($stokMasukRange) ?></strong> transaksi</p>
                    <p class="mb-0">Jumlah: <strong><?= array_sum(array_column($stokMasukRange, 'jumlah')) ?></strong> unit</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header gradient bg-warning">
                    <h5 class="mb-0"><i class="bi bi-box-arrow-left me-2"></i>Stok Keluar</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">Total: <strong><?= count($stokKeluarRange) ?></strong> transaksi</p>
                    <p class="mb-0">Jumlah: <strong><?= array_sum(array_column($stokKeluarRange, 'jumlah')) ?></strong> unit</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4 animate-fadeInUp">
        <div class="card-header gradient bg-primary">
            <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Laporan Stok Barang</h5>
        </div>
        <div class="card-body p-0">
            <?php if (empty($barangList)): ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h5>Tidak Ada Data</h5>
                <p>Belum ada data barang yang tersedia.</p>
            </div>
            <?php else: ?>
            <div class="table-wrapper">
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
            <?php endif; ?>
        </div>
    </div>

    <div class="card animate-fadeInUp">
        <div class="card-header gradient bg-info">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi (<?= formatDate($start_date) ?> - <?= formatDate($end_date) ?>)</h5>
        </div>
        <div class="card-body">
            <h6 class="text-success mb-3"><i class="bi bi-box-arrow-in-right me-1"></i>Stok Masuk</h6>
            <?php if (empty($stokMasukRange)): ?>
            <div class="empty-state">
                <i class="bi bi-calendar-x"></i>
                <h5>Tidak Ada Data</h5>
                <p>Tidak ada transaksi stok masuk pada periode yang dipilih.</p>
            </div>
            <?php else: ?>
            <div class="table-wrapper mb-4">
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
                        <?php foreach ($stokMasukRange as $sm): ?>
                        <tr>
                            <td><?= formatDate($sm['tanggal']) ?></td>
                            <td><?= htmlspecialchars($sm['nama_barang']) ?></td>
                            <td><?= $sm['jumlah'] ?></td>
                            <td><?= htmlspecialchars($sm['keterangan'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <h6 class="text-warning mb-3"><i class="bi bi-box-arrow-left me-1"></i>Stok Keluar</h6>
            <?php if (empty($stokKeluarRange)): ?>
            <div class="empty-state">
                <i class="bi bi-calendar-x"></i>
                <h5>Tidak Ada Data</h5>
                <p>Tidak ada transaksi stok keluar pada periode yang dipilih.</p>
            </div>
            <?php else: ?>
            <div class="table-wrapper">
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
                        <?php foreach ($stokKeluarRange as $sk): ?>
                        <tr>
                            <td><?= formatDate($sk['tanggal']) ?></td>
                            <td><?= htmlspecialchars($sk['nama_barang']) ?></td>
                            <td><?= $sk['jumlah'] ?></td>
                            <td><?= htmlspecialchars($sk['keterangan'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>