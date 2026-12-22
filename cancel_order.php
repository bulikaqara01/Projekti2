<?php
require_once __DIR__ . '/app/functions.php';
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('track_order.php');
verify_csrf();
$s=db()->prepare("SELECT id,status FROM orders WHERE order_number=? AND email=?");
$s->execute([trim($_POST['order_number']??''),trim($_POST['email']??'')]);$o=$s->fetch();
if($o && $o['status']==='pending'){
 $pdo=db();$pdo->beginTransaction();
 $pdo->prepare("UPDATE orders SET status='cancelled',cancelled_at=NOW() WHERE id=? AND status='pending'")->execute([$o['id']]);
 $lines=$pdo->prepare("SELECT product_id,quantity FROM order_items WHERE order_id=?");$lines->execute([$o['id']]);
 $restore=$pdo->prepare("UPDATE products SET stock=stock+? WHERE id=?");
 foreach($lines as $line)if($line['product_id'])$restore->execute([$line['quantity'],$line['product_id']]);
 $pdo->commit();
}
redirect('track_order.php');
