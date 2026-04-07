<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

$stokKeluarModel = new StokKeluar();
$barangModel = new Barang();
$stokKeluarList = $stokKeluarModel->getAll();
$barangList = $barangModel->getAll();
$page_title = 'Stok Keluar';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4 animate-fadeInUp">
    <h2 class="page-title mb-0"><i class="bi bi-arrow-up-circle"></i> Stok Keluar</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Stok Keluar
    </button>
</div>

<div class="search-bar">
    <i class="bi bi-search"></i>
    <input type="text" id="searchInput" placeholder="Cari stok keluar...">
</div>

<div class="table-wrapper">
    <?php if (empty($stokKeluarList)): ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h5>Belum ada stok keluar</h5>
            <p>Klik "Tambah Stok Keluar" untuk menambahkan.</p>
        </div>
    <?php else: ?>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th>Nama Barang</th>
                <th width="10%">Jumlah</th>
                <th>Keterangan</th>
                <th width="10%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stokKeluarList as $i => $sk): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= formatDate($sk['tanggal']) ?></td>
                <td><strong><?= htmlspecialchars($sk['nama_barang']) ?></strong></td>
                <td><span class="badge bg-warning text-dark">-<?= $sk['jumlah'] ?></span></td>
                <td class="text-muted"><?= htmlspecialchars($sk['keterangan'] ?? '-') ?></td>
                <td>
                    <form method="POST" action="stok-keluar-handler.php" class="d-inline"
                          data-confirm="Yakin ingin menghapus data ini? Stok akan dikembalikan.">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $sk['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="stok-keluar-handler.php" class="modal-content needs-validation" novalidate>
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <div class="modal-header gradient bg-primary">
                <h5 class="modal-title text-white"><i class="bi bi-arrow-up-circle me-2"></i>Tambah Stok Keluar</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Barang</label>
                    <select class="form-select" name="barang_id" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php foreach ($barangList as $b): ?>
                            <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['nama_barang']) ?> (Stok: <?= $b['stok'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="jumlah" min="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea class="form-control" name="keterangan" rows="2" placeholder="Keterangan tambahan..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>
