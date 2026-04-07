<?php
ob_start(); // ← output buffering baru dimulai di SINI
/**
 * Main Bootstrap File
 * Load configuration and core files
 */

// Load database configuration
require_once __DIR__ . '/config/database.php';

// Load core classes
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Helper.php';

// Load models
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Barang.php';
require_once __DIR__ . '/models/StokMasuk.php';
require_once __DIR__ . '/models/StokKeluar.php';
require_once __DIR__ . '/models/Permintaan.php';

// Set error reporting
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Initialize database
$db = Database::getInstance();