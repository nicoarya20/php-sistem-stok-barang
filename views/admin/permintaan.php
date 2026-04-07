<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

$permintaanModel = new Permintaan();
$permintaanList = $permintaanModel->getAll();
$pendingCount = $permintaanModel->countByStatus('pending');
$approvedCount = $permintaanModel->countByStatus('disetujui');
$rejectedCount = $permintaanModel->countByStatus('ditolak');
$page_title = 'Permintaan Barang';
ob_start();
?>

<div class="animate-fadeInUp">
    <h2 class="page-title"><i class="bi bi-cart-check"></i> Permintaan Barang</h2>
</div>

<div class="row g-3 mb-4 stagger-children">
    <div class="col-md-4">
        <div class="stat-card bg-warning">
            <div class="stat-label">Pending</div>
            <div class="stat-value"><?= $pendingCount ?></div>
            <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-success">
            <div class="stat-label">Disetujui</div>
            <div class="stat-value"><?= $approvedCount ?></div>
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-danger">
            <div class="stat-label">Ditolak</div>
            <div class="stat-value"><?= $rejectedCount ?></div>
            <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
        </div>
    </div>
</div>

<div class="search-bar">
    <i class="bi bi-search"></i>
    <input type="text" id="searchInput" placeholder="Cari permintaan...">
</div>

<div class="table-wrapper">
    <?php if (empty($permintaanList)): ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h5>Belum ada permintaan</h5>
            <p>Permintaan barang dari karyawan akan muncul di sini.</p>
        </div>
    <?php else: ?>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="10%">Tanggal</th>
                <th>Peminta</th>
                <th>Barang</th>
                <th width="8%">Jumlah</th>
                <th>Keterangan</th>
                <th width="10%">Status</th>
                <th width="14%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($permintaanList as $i => $p): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= formatDate($p['tanggal']) ?></td>
                <td><?= htmlspecialchars($p['nama_user']) ?></td>
                <td><strong><?= htmlspecialchars($p['nama_barang']) ?></strong></td>
                <td><?= $p['jumlah'] ?></td>
                <td class="text-muted"><?= htmlspecialchars($p['keterangan'] ?? '-') ?></td>
                <td>
                    <?php if ($p['status'] === 'pending'): ?>
                        <span class="badge bg-warning">Pending</span>
                    <?php elseif ($p['status'] === 'disetujui'): ?>
                        <span class="badge bg-success">Disetujui</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Ditolak</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($p['status'] === 'pending'): ?>
                        <div class="action-buttons">
                            <form method="POST" action="permintaan-handler.php" class="d-inline"
                                  data-confirm="Setujui permintaan <?= htmlspecialchars($p['nama_barang']) ?> sebanyak <?= $p['jumlah'] ?>?">
                                <input type="hidden" name="action" value="approve">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check-lg"></i></button>
                            </form>
                            <form method="POST" action="permintaan-handler.php" class="d-inline"
                                  data-confirm="Tolak permintaan <?= htmlspecialchars($p['nama_barang']) ?>?">
                                <input type="hidden" name="action" value="reject">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-x-lg"></i></button>
                            </form>
                        </div>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>
