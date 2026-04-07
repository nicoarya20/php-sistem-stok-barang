<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

$barangModel = new Barang();
$stokMasukModel = new StokMasuk();
$stokKeluarModel = new StokKeluar();
$permintaanModel = new Permintaan();

// Real data queries
$totalBarang = count($barangModel->getAll());
$permintaanPending = $permintaanModel->countByStatus('pending');

// Today's stock in
$today = date('Y-m-d');
$stokMasukToday = $stokMasukModel->getConnection()->prepare("SELECT COALESCE(SUM(jumlah), 0) as total FROM stok_masuk WHERE tanggal = :today");
$stokMasukToday->execute(['today' => $today]);
$stokMasukTodayCount = $stokMasukToday->fetch()['total'];

// Today's stock out
$stokKeluarToday = $stokKeluarModel->getConnection()->prepare("SELECT COALESCE(SUM(jumlah), 0) as total FROM stok_keluar WHERE tanggal = :today");
$stokKeluarToday->execute(['today' => $today]);
$stokKeluarTodayCount = $stokKeluarToday->fetch()['total'];

// Chart data: stok masuk vs keluar last 7 days
$labels = [];
$masukData = [];
$keluarData = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('d/m', strtotime($date));

    $sm = $stokMasukModel->getConnection()->prepare("SELECT COALESCE(SUM(jumlah), 0) as total FROM stok_masuk WHERE tanggal = :date");
    $sm->execute(['date' => $date]);
    $masukData[] = (int)$sm->fetch()['total'];

    $sk = $stokKeluarModel->getConnection()->prepare("SELECT COALESCE(SUM(jumlah), 0) as total FROM stok_keluar WHERE tanggal = :date");
    $sk->execute(['date' => $date]);
    $keluarData[] = (int)$sk->fetch()['total'];
}

// Chart data: permintaan by status
$permintaanCounts = [
    'pending' => $permintaanModel->countByStatus('pending'),
    'disetujui' => $permintaanModel->countByStatus('disetujui'),
    'ditolak' => $permintaanModel->countByStatus('ditolak'),
];

// Recent activity (last 5 transactions from all tables)
$recentActivity = [];

$smRecent = $stokMasukModel->getConnection()->query("
    SELECT 'masuk' as jenis, sm.tanggal, b.nama_barang, sm.jumlah, sm.keterangan
    FROM stok_masuk sm JOIN barang b ON sm.barang_id = b.id
    ORDER BY sm.created_at DESC LIMIT 3
");
foreach ($smRecent->fetchAll() as $row) {
    $recentActivity[] = $row;
}

$skRecent = $stokKeluarModel->getConnection()->query("
    SELECT 'keluar' as jenis, sk.tanggal, b.nama_barang, sk.jumlah, sk.keterangan
    FROM stok_keluar sk JOIN barang b ON sk.barang_id = b.id
    ORDER BY sk.created_at DESC LIMIT 3
");
foreach ($skRecent->fetchAll() as $row) {
    $recentActivity[] = $row;
}

// Sort by date descending
usort($recentActivity, function ($a, $b) {
    return strtotime($b['tanggal']) <=> strtotime($a['tanggal']);
});
$recentActivity = array_slice($recentActivity, 0, 5);

$page_title = 'Dashboard';
ob_start();
?>

<div class="animate-fadeInUp">
    <h2 class="page-title"><i class="bi bi-speedometer2"></i> Dashboard Admin</h2>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4 stagger-children">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-primary">
            <div class="stat-label">Total Barang</div>
            <div class="stat-value"><?= $totalBarang ?></div>
            <div class="stat-icon"><i class="bi bi-box"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-success">
            <div class="stat-label">Stok Masuk Hari Ini</div>
            <div class="stat-value"><?= $stokMasukTodayCount ?></div>
            <div class="stat-icon"><i class="bi bi-arrow-down-circle"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-warning">
            <div class="stat-label">Permintaan Pending</div>
            <div class="stat-value"><?= $permintaanPending ?></div>
            <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-danger">
            <div class="stat-label">Stok Keluar Hari Ini</div>
            <div class="stat-value"><?= $stokKeluarTodayCount ?></div>
            <div class="stat-icon"><i class="bi bi-arrow-up-circle"></i></div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header gradient bg-primary">
                <i class="bi bi-graph-up me-2"></i> Stok Masuk vs Keluar (7 Hari Terakhir)
            </div>
            <div class="card-body">
                <canvas id="stockChart" height="80"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header gradient bg-info">
                <i class="bi bi-pie-chart me-2"></i> Status Permintaan
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="permintaanChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-clock-history me-2"></i> Aktivitas Terbaru
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentActivity)): ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h5>Belum ada aktivitas</h5>
                <p>Aktivitas stok masuk dan keluar akan muncul di sini.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentActivity as $act): ?>
                        <tr>
                            <td><?= formatDate($act['tanggal']) ?></td>
                            <td>
                                <?php if ($act['jenis'] === 'masuk'): ?>
                                    <span class="badge bg-success"><i class="bi bi-arrow-down me-1"></i>Stok Masuk</span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><i class="bi bi-arrow-up me-1"></i>Stok Keluar</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($act['nama_barang']) ?></td>
                            <td>
                                <strong><?= $act['jumlah'] ?></strong>
                            </td>
                            <td class="text-muted"><?= htmlspecialchars($act['keterangan'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Stock Trend Chart
    const stockCtx = document.getElementById('stockChart').getContext('2d');
    new Chart(stockCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [
                {
                    label: 'Stok Masuk',
                    data: <?= json_encode($masukData) ?>,
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                },
                {
                    label: 'Stok Keluar',
                    data: <?= json_encode($keluarData) ?>,
                    borderColor: '#e74a3b',
                    backgroundColor: 'rgba(231, 74, 59, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // Permintaan Doughnut Chart
    const permCtx = document.getElementById('permintaanChart').getContext('2d');
    const permCounts = <?= json_encode($permintaanCounts) ?>;
    const totalPerm = permCounts.pending + permCounts.disetujui + permCounts.ditolak;

    if (totalPerm > 0) {
        new Chart(permCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Disetujui', 'Ditolak'],
                datasets: [{
                    data: [permCounts.pending, permCounts.disetujui, permCounts.ditolak],
                    backgroundColor: ['#f6c23e', '#1cc88a', '#e74a3b'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true } }
                }
            }
        });
    } else {
        document.getElementById('permintaanChart').parentElement.innerHTML =
            '<div class="empty-state py-4"><i class="bi bi-inbox" style="font-size:2rem"></i><p class="mt-2 mb-0">Belum ada permintaan</p></div>';
    }
});
</script>
