<?php
require_once __DIR__ . '/../../index.php';
requireRole('karyawan');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('error', 'Token CSRF tidak valid');
    redirect('views/karyawan/permintaan.php');
}

if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Token CSRF tidak valid');
    redirect('views/karyawan/permintaan.php');
}

$action = $_POST['action'] ?? '';

if ($action === 'add') {
    $permintaanModel = new Permintaan();
    $data = [
        'barang_id' => (int)$_POST['barang_id'],
        'user_id' => currentUser()['id'],
        'jumlah' => (int)$_POST['jumlah'],
        'tanggal' => sanitize($_POST['tanggal']),
        'keterangan' => sanitize($_POST['keterangan'] ?? '')
    ];
    
    if ($permintaanModel->create($data)) {
        setFlash('success', 'Permintaan berhasil dikirim');
    } else {
        setFlash('error', 'Permintaan gagal dikirim');
    }
}

redirect('views/karyawan/permintaan.php');