<?php
require_once __DIR__ . '/../../index.php';
requireRole('karyawan');

$barangModel = new Barang();
$barangList = $barangModel->getAll();

$page_title = 'Stok Barang';
ob_start();
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-box"></i> Stok Barang</h2>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Stok Tersedia</th>
                            <th>Satuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($barangList)): ?>
                        <tr><td colspan="5" class="text-center">Tidak ada data barang</td></tr>
                        <?php else: ?>
                        <?php $no = 1; foreach ($barangList as $b): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                            <td>
                                <strong><?= $b['stok'] ?></strong>
                            </td>
                            <td><?= htmlspecialchars($b['satuan']) ?></td>
                            <td>
                                <?php if ($b['stok'] <= 5): ?>
                                <span class="badge bg-danger">Kritis</span>
                                <?php elseif ($b['stok'] <= 10): ?>
                                <span class="badge bg-warning">Rendah</span>
                                <?php else: ?>
                                <span class="badge bg-success">Tersedia</span>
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
    
    <div class="mt-3">
        <a href="permintaan.php" class="btn btn-primary">
            <i class="bi bi-cart-plus"></i> Buat Permintaan Baru
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>