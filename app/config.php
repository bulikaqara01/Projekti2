<?php
declare(strict_types=1);

define('APP_NAME', 'OLD MONEY');
define('BASE_URL', ''); // Change if your folder has another name.
define('DB_HOST', 'db.fr-roub1.bengt.wasmernet.com');
define('DB_NAME', 'db_e3cf9db1');
define('DB_USER', 'user_edcf5e1d');
define('DB_PASS', 'pw_L2oO8P9wn7qttpOW0pkCKnXkunzRdJ1S');
define('CURRENCY', '€');
define('ADMIN_SESSION_KEY', 'oldmoney_admin_id');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
