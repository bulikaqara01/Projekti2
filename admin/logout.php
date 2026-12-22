<?php
require_once __DIR__ . '/../app/functions.php';
unset($_SESSION[ADMIN_SESSION_KEY]);session_regenerate_id(true);redirect('admin/login.php');
