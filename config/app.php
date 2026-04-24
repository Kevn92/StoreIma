<?php

// ============================================================
// Konfigurasi Aplikasi ImaStore
// ============================================================

define('APP_NAME',    'ImaStore');
define('APP_VERSION', '1.0.0');
define('BASE_URL',    'http://localhost/ImaStore/public');
define('UPLOAD_DIR',  dirname(__DIR__) . '/public/uploads/');
define('UPLOAD_URL',  BASE_URL . '/uploads/');

// Timezone
date_default_timezone_set('Asia/Jakarta');
