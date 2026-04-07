<?php
require_once __DIR__ . '/../../index.php';

$userModel = new User();
$userModel->logout();

setFlash('success', 'Anda telah berhasil logout');
redirect('views/auth/login.php');