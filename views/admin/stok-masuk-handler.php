<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/admin/stok-masuk.php');
}

// CSRF Verification
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Token CSRF tidak valid');
    redirect('views/admin/stok-masuk.php');
}

$action = $_POST['action'] ?? '';
$stokMasukModel = new StokMasuk();

switch ($action) {
    case 'add':
        $data = [
            'barang_id' => (int)$_POST['barang_id'],
            'jumlah' => (int)$_POST['jumlah'],
            'tanggal' => sanitize($_POST['tanggal']),
            'keterangan' => sanitize($_POST['keterangan'] ?? '')
        ];
        
        try {
            if ($stokMasukModel->create($data)) {
                setFlash('success', 'Stok masuk berhasil ditambahkan');
            } else {
                setFlash('error', 'Stok masuk gagal ditambahkan');
            }
        } catch (Exception $e) {
            setFlash('error', $e->getMessage());
        }
        break;
        
    case 'delete':
        $id = (int)$_POST['id'];
        if ($stokMasukModel->delete($id)) {
            setFlash('success', 'Stok masuk berhasil dihapus');
        } else {
            setFlash('error', 'Stok masuk gagal dihapus');
        }
        break;
        
    default:
        setFlash('error', 'Aksi tidak valid');
        break;
}

redirect('views/admin/stok-masuk.php');