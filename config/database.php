<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gudang_barang');

// Application Configuration
define('APP_NAME', 'Sistem Informasi Gudang');
define('APP_URL', 'http://localhost/gudang-app');
define('APP_ENV', 'development');

// Path Configuration
define('BASE_PATH', dirname(__DIR__));
define('CONFIG_PATH', BASE_PATH . '/config');
define('CORE_PATH', BASE_PATH . '/core');
define('MODEL_PATH', BASE_PATH . '/models');
define('CONTROLLER_PATH', BASE_PATH . '/controllers');
define('VIEW_PATH', BASE_PATH . '/views');
define('ASSET_PATH', BASE_PATH . '/assets');

// Session Configuration
define('SESSION_LIFETIME', 3600); // 1 hour

// Password Configuration
define('PASSWORD_HASH_ALGO', PASSWORD_BCRYPT);
define('PASSWORD_HASH_COST', 10);