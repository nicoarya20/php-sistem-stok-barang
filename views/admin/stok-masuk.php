<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

$stokMasukModel = new StokMasuk();
$barangModel = new Barang();
$stokMasukList = $stokMasukModel->getAll();
$barangList = $barangModel->getAll();

$page_title = 'Stok Masuk';
ob_start();
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="bi bi-arrow-down-circle"></i> Stok Masuk</h2>
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> Tambah Stok Masuk
            </button>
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
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stokMasukList)): ?>
                        <tr><td colspan="6" class="text-center">Tidak ada data stok masuk</td></tr>
                        <?php else: ?>
                        <?php $no = 1; foreach ($stokMasukList as $sm): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= formatDate($sm['tanggal']) ?></td>
                            <td><?= htmlspecialchars($sm['nama_barang']) ?></td>
                            <td><span class="badge bg-success"><?= $sm['jumlah'] ?> <?= htmlspecialchars($sm['satuan']) ?></span></td>
                            <td><?= htmlspecialchars($sm['keterangan'] ?? '-') ?></td>
                            <td>
                                <form method="POST" action="stok-masuk-handler.php" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus stok masuk ini? Stok akan dikurangi.')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $sm['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                                </form>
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

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="stok-masuk-handler.php">
                <input type="hidden" name="action" value="add">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Stok Masuk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="barang_id" class="form-label">Barang</label>
                        <select class="form-select" id="barang_id" name="barang_id" required>
                            <option value="">Pilih Barang</option>
                            <?php foreach ($barangList as $b): ?>
                            <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['nama_barang']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>