<?php
require_once __DIR__ . '/../../index.php';
requireRole('karyawan');

$barangModel = new Barang();
$barangList = $barangModel->getAll();

$page_title = 'Stok Barang';
ob_start();
?>

<div class="container">
    <div class="page-title animate-fadeInUp">
        <i class="bi bi-box"></i> Stok Barang
    </div>

    <div class="search-bar animate-fadeInUp" style="animation-delay: 0.1s;">
        <i class="bi bi-search"></i>
        <input type="text" id="searchInput" placeholder="Cari barang..." onkeyup="filterTable()">
    </div>

    <div class="table-wrapper animate-fadeInUp" style="animation-delay: 0.2s;">
        <table class="table table-striped table-hover" id="stokTable">
            <thead>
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
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h5>Tidak ada data barang</h5>
                            <p>Belum ada barang yang terdaftar dalam sistem</p>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php $no = 1; foreach ($barangList as $b): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                    <td><strong><?= $b['stok'] ?></strong></td>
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

    <div class="mt-4 animate-fadeInUp" style="animation-delay: 0.3s;">
        <a href="permintaan.php" class="btn btn-primary btn-lg">
            <i class="bi bi-cart-plus"></i> Buat Permintaan Baru
        </a>
    </div>
</div>

<script>
function filterTable() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const table = document.getElementById('stokTable');
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(input) ? '' : 'none';
    });
}
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>