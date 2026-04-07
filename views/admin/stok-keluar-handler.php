<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/admin/stok-keluar.php');
}

// CSRF Verification
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Token CSRF tidak valid');
    redirect('views/admin/stok-keluar.php');
}

$action = $_POST['action'] ?? '';
$stokKeluarModel = new StokKeluar();

switch ($action) {
    case 'add':
        $data = [
            'barang_id' => (int)$_POST['barang_id'],
            'jumlah' => (int)$_POST['jumlah'],
            'tanggal' => sanitize($_POST['tanggal']),
            'keterangan' => sanitize($_POST['keterangan'] ?? '')
        ];
        
        try {
            if ($stokKeluarModel->create($data)) {
                setFlash('success', 'Stok keluar berhasil ditambahkan');
            } else {
                setFlash('error', 'Stok keluar gagal ditambahkan');
            }
        } catch (Exception $e) {
            setFlash('error', $e->getMessage());
        }
        break;
        
    case 'delete':
        $id = (int)$_POST['id'];
        if ($stokKeluarModel->delete($id)) {
            setFlash('success', 'Stok keluar berhasil dihapus');
        } else {
            setFlash('error', 'Stok keluar gagal dihapus');
        }
        break;
        
    default:
        setFlash('error', 'Aksi tidak valid');
        break;
}

redirect('views/admin/stok-keluar.php');