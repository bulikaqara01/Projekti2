<?php
require_once __DIR__ . '/app/functions.php';
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('checkout.php');
verify_csrf(); $items=cart_items(); if(!$items) redirect('cart.php');
$name=trim($_POST['customer_name']??'');$email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);
$phone=trim($_POST['phone']??'');$city=trim($_POST['city']??'');$address=trim($_POST['address']??'');
$postal=trim($_POST['postal_code']??'');$note=trim($_POST['note']??'');
$payment=$_POST['payment_method']??'cash_on_delivery';
if(!$name||!$email||!$phone||!$city||!$address||!in_array($payment,['cash_on_delivery','bank_transfer'],true)){http_response_code(422);exit('Please complete all required fields with a valid email.');}
$pdo=db();
try{
 $pdo->beginTransaction();
 foreach($items as $it){
  $s=$pdo->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?");$s->execute([$it['quantity'],$it['id'],$it['quantity']]);
  if($s->rowCount()!==1)throw new RuntimeException('A product is no longer available in the requested quantity. Please return to your bag.');
 }
 $orderNo='OM-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
 $total=array_sum(array_map(fn($x)=>(float)$x['line_total'],$items));
 $s=$pdo->prepare("INSERT INTO orders(order_number,customer_name,email,phone,address,city,postal_code,note,payment_method,total,status) VALUES(?,?,?,?,?,?,?,?,?,?, 'pending')");
 $s->execute([$orderNo,$name,$email,$phone,$address,$city,$postal,$note,$payment,$total]);$orderId=(int)$pdo->lastInsertId();
 $line=$pdo->prepare("INSERT INTO order_items(order_id,product_id,product_name,unit_price,quantity,line_total) VALUES(?,?,?,?,?,?)");
 foreach($items as $it)$line->execute([$orderId,$it['id'],$it['name'],$it['price'],$it['quantity'],$it['line_total']]);
 $pdo->commit();$_SESSION['cart']=[];
 $_SESSION['last_order']=['number'=>$orderNo,'email'=>$email];
 redirect('order_success.php');
}catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();http_response_code(400);echo '<p>'.e($ex->getMessage()).'</p><a href="'.e(url('cart.php')).'">Return to bag</a>';exit;}
