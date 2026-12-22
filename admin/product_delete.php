<?php
require_once __DIR__ . '/../app/functions.php';require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('admin/products.php');verify_csrf();
$id=(int)($_POST['id']??0);db()->prepare("DELETE FROM products WHERE id=?")->execute([$id]);redirect('admin/products.php');
