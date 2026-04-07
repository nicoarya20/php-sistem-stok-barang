<?php
require_once __DIR__ . '/../../index.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('views/admin/permintaan.php');
}

// CSRF Verification
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Token CSRF tidak valid');
    redirect('views/admin/permintaan.php');
}

$action = $_POST['action'] ?? '';
$permintaanModel = new Permintaan();

switch ($action) {
    case 'approve':
        $id = (int)$_POST['id'];
        if ($permintaanModel->approve($id)) {
            setFlash('success', 'Permintaan berhasil disetujui');
        } else {
            setFlash('error', 'Permintaan gagal disetujui');
        }
        break;
        
    case 'reject':
        $id = (int)$_POST['id'];
        if ($permintaanModel->reject($id)) {
            setFlash('success', 'Permintaan berhasil ditolak');
        } else {
            setFlash('error', 'Permintaan gagal ditolak');
        }
        break;
        
    default:
        setFlash('error', 'Aksi tidak valid');
        break;
}

redirect('views/admin/permintaan.php');