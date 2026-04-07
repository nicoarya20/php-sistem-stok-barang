<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

$barangModel = new Barang();
$barangList = $barangModel->getAll();
$page_title = 'Manajemen Barang';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4 animate-fadeInUp">
    <h2 class="page-title mb-0"><i class="bi bi-box"></i> Manajemen Barang</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Barang
    </button>
</div>

<div class="search-bar">
    <i class="bi bi-search"></i>
    <input type="text" id="searchInput" placeholder="Cari barang...">
</div>

<div class="table-wrapper">
    <?php if (empty($barangList)): ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h5>Belum ada barang</h5>
            <p>Klik "Tambah Barang" untuk menambahkan barang baru.</p>
        </div>
    <?php else: ?>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Barang</th>
                <th width="10%">Stok</th>
                <th width="10%">Satuan</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($barangList as $i => $b): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><strong><?= htmlspecialchars($b['nama_barang']) ?></strong></td>
                <td>
                    <?php if ($b['stok'] <= 5): ?>
                        <span class="badge bg-danger"><?= $b['stok'] ?></span>
                    <?php elseif ($b['stok'] <= 10): ?>
                        <span class="badge bg-warning"><?= $b['stok'] ?></span>
                    <?php else: ?>
                        <span class="badge bg-success"><?= $b['stok'] ?></span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($b['satuan']) ?></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-warning btn-sm edit-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal"
                                data-id="<?= $b['id'] ?>"
                                data-nama_barang="<?= htmlspecialchars($b['nama_barang']) ?>"
                                data-stok="<?= $b['stok'] ?>"
                                data-satuan="<?= htmlspecialchars($b['satuan']) ?>">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="barang-handler.php" class="d-inline"
                              data-confirm="Yakin ingin menghapus <?= htmlspecialchars($b['nama_barang']) ?>?">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $b['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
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
        <form method="POST" action="barang-handler.php" class="modal-content needs-validation" novalidate>
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <div class="modal-header gradient bg-primary">
                <h5 class="modal-title text-white"><i class="bi bi-plus-circle me-2"></i>Tambah Barang Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" name="nama_barang" required placeholder="Nama barang">
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" class="form-control" name="stok" value="0" min="0">
                </div>
                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" class="form-control" name="satuan" required placeholder="unit, kg, rim, dll">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="barang-handler.php" class="modal-content needs-validation" novalidate>
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <div class="modal-header gradient bg-warning">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="editId">
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" name="nama_barang" id="editNamaBarang" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" class="form-control" name="stok" id="editStok" min="0">
                </div>
                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" class="form-control" name="satuan" id="editSatuan" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg me-1"></i>Update</button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>
