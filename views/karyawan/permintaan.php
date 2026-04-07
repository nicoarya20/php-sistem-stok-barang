<?php
require_once __DIR__ . '/../../index.php';
requireRole('karyawan');

$barangModel = new Barang();
$permintaanModel = new Permintaan();
$barangList = $barangModel->getAll();
$sayaPermintaan = $permintaanModel->getByUserId(currentUser()['id']);

$page_title = 'Permintaan Saya';
ob_start();
?>

<div class="container">
    <div class="row mb-4 animate-fadeInUp">
        <div class="col-md-6">
            <div class="page-title" style="margin-bottom: 0;">
                <i class="bi bi-cart-plus"></i> Permintaan Saya
            </div>
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> Buat Permintaan Baru
            </button>
        </div>
    </div>

    <div class="search-bar animate-fadeInUp" style="animation-delay: 0.1s;">
        <i class="bi bi-search"></i>
        <input type="text" id="searchInput" placeholder="Cari permintaan..." onkeyup="filterTable()">
    </div>

    <div class="table-wrapper animate-fadeInUp" style="animation-delay: 0.2s;">
        <table class="table table-striped table-hover" id="permintaanTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sayaPermintaan)): ?>
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h5>Belum ada permintaan</h5>
                            <p>Anda belum membuat permintaan barang apapun</p>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php $no = 1; foreach ($sayaPermintaan as $p): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= formatDate($p['tanggal']) ?></td>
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
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterTable() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const table = document.getElementById('permintaanTable');
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(input) ? '' : 'none';
    });
}
</script>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="permintaan-handler.php">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <div class="modal-header gradient bg-primary">
                    <h5 class="modal-title">Buat Permintaan Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="barang_id" class="form-label">Barang</label>
                        <select class="form-select" id="barang_id" name="barang_id" required>
                            <option value="">Pilih Barang</option>
                            <?php foreach ($barangList as $b): ?>
                            <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['nama_barang']) ?> (Stok: <?= $b['stok'] ?>)</option>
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
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Alasan permintaan"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim Permintaan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>