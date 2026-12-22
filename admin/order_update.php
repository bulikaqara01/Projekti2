<?php
require_once __DIR__ . '/../app/functions.php';require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('admin/orders.php');verify_csrf();
$id=(int)($_POST['id']??0);$status=$_POST['status']??'pending';
if(in_array($status,['pending','processing','shipped','completed','cancelled'],true)){
 $s=db()->prepare("SELECT status FROM orders WHERE id=?");$s->execute([$id]);$old=$s->fetchColumn();
 if($old!==false && $old!==$status){
  $pdo=db();$pdo->beginTransaction();
  if($status==='cancelled' && $old!=='cancelled'){
   $q=$pdo->prepare("SELECT product_id,quantity FROM order_items WHERE order_id=?");$q->execute([$id]);$restore=$pdo->prepare("UPDATE products SET stock=stock+? WHERE id=?");foreach($q as $line)if($line['product_id'])$restore->execute([$line['quantity'],$line['product_id']]);
  }
  if($old==='cancelled' && $status!=='cancelled'){
   $q=$pdo->prepare("SELECT product_id,quantity FROM order_items WHERE order_id=?");$q->execute([$id]);$deduct=$pdo->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?");foreach($q as $line)if($line['product_id']){$deduct->execute([$line['quantity'],$line['product_id'],$line['quantity']]);if(!$deduct->rowCount())throw new RuntimeException('Not enough stock to reactivate this order.');}
  }
  $pdo->prepare("UPDATE orders SET status=?,cancelled_at=IF(?='cancelled',NOW(),NULL) WHERE id=?")->execute([$status,$status,$id]);$pdo->commit();
 }
}
redirect('admin/orders.php');
