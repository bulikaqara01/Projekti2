<?php
declare(strict_types=1);

define('APP_NAME', 'OLD MONEY');
define('BASE_URL', ''); // Change if your folder has another name.
// Wasmer injects DB_HOST, DB_PORT, DB_NAME, DB_USERNAME and DB_PASSWORD.
// The fallbacks keep the project usable with a local Laragon MySQL install.
define('DB_HOST', getenv('DB_HOST') ?: 'db.fr-roub1.bengt.wasmernet.com');
define('DB_PORT', getenv('DB_PORT') ?: '20184');
define('DB_NAME', getenv('DB_NAME') ?: 'db_e3cf9db1');
define('DB_USER', getenv('DB_USERNAME') ?: 'user_edcf5e1d');
define('DB_PASS', getenv('DB_PASSWORD') ?: 'pw_L2oO8P9wn7qttpOW0pkCKnXkunzRdJ1S');
define('CURRENCY', '€');
define('ADMIN_SESSION_KEY', 'oldmoney_admin_id');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
