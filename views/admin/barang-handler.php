<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/admin/barang.php');
}

// CSRF Verification
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Token CSRF tidak valid');
    redirect('views/admin/barang.php');
}

$action = $_POST['action'] ?? '';
$barangModel = new Barang();

switch ($action) {
    case 'add':
        $data = [
            'nama_barang' => sanitize($_POST['nama_barang']),
            'stok' => (int)$_POST['stok'],
            'satuan' => sanitize($_POST['satuan'])
        ];
        
        if ($barangModel->create($data)) {
            setFlash('success', 'Barang berhasil ditambahkan');
        } else {
            setFlash('error', 'Barang gagal ditambahkan');
        }
        break;
        
    case 'edit':
        $id = (int)$_POST['id'];
        $data = [
            'nama_barang' => sanitize($_POST['nama_barang']),
            'stok' => (int)$_POST['stok'],
            'satuan' => sanitize($_POST['satuan'])
        ];
        
        if ($barangModel->update($id, $data)) {
            setFlash('success', 'Barang berhasil diupdate');
        } else {
            setFlash('error', 'Barang gagal diupdate');
        }
        break;
        
    case 'delete':
        $id = (int)$_POST['id'];
        if ($barangModel->delete($id)) {
            setFlash('success', 'Barang berhasil dihapus');
        } else {
            setFlash('error', 'Barang gagal dihapus');
        }
        break;
        
    default:
        setFlash('error', 'Aksi tidak valid');
        break;
}

redirect('views/admin/barang.php');