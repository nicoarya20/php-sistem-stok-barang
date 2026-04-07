<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

$permintaanModel = new Permintaan();
$permintaanList = $permintaanModel->getAll();

$page_title = 'Permintaan Barang';
ob_start();
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-cart-check"></i> Permintaan Barang</h2>
        </div>
    </div>
    
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h6>Pending</h6>
                    <h3><?= $permintaanModel->countByStatus('pending') ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6>Disetujui</h6>
                    <h3><?= $permintaanModel->countByStatus('disetujui') ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h6>Ditolak</h6>
                    <h3><?= $permintaanModel->countByStatus('ditolak') ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Peminta</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($permintaanList)): ?>
                        <tr><td colspan="8" class="text-center">Tidak ada data permintaan</td></tr>
                        <?php else: ?>
                        <?php $no = 1; foreach ($permintaanList as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= formatDate($p['tanggal']) ?></td>
                            <td><?= htmlspecialchars($p['nama_user']) ?></td>
                            <td><?= htmlspecialchars($p['nama_barang']) ?></td>
                            <td><?= $p['jumlah'] ?> <?= htmlspecialchars($p['satuan']) ?></td>
                            <td><?= htmlspecialchars($p['keterangan'] ?? '-') ?></td>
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
                                <form method="POST" action="permintaan-handler.php" class="d-inline">
                                    <input type="hidden" name="action" value="approve">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setujui permintaan ini?')">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                </form>
                                <form method="POST" action="permintaan-handler.php" class="d-inline">
                                    <input type="hidden" name="action" value="reject">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak permintaan ini?')">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                                <?php else: ?>
                                <span class="text-muted">-</span>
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