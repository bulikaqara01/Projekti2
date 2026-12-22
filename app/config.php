<?php
declare(strict_types=1);

define('APP_NAME', 'OLD MONEY');
define('BASE_URL', ''); // Change if your folder has another name.
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'oldmoney_store');
define('DB_USER', 'root');
define('DB_PASS', 'liburn');
define('CURRENCY', '€');
define('ADMIN_SESSION_KEY', 'oldmoney_admin_id');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
