<?php
require_once __DIR__ . '/app/functions.php';
$order=null;$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$number=trim($_POST['order_number']??'');$email=trim($_POST['email']??'');
 $s=db()->prepare("SELECT * FROM orders WHERE order_number=? AND email=?");$s->execute([$number,$email]);$order=$s->fetch();
 if(!$order)$error='We could not find an order with those details.';
} elseif(!empty($_GET['order'])&&!empty($_SESSION['last_order'])){
 $s=db()->prepare("SELECT * FROM orders WHERE order_number=? AND email=?");$s->execute([$_GET['order'],$_SESSION['last_order']['email']]);$order=$s->fetch();
}
render_header('Track your order');
?>
<section class="section-wrap page-section narrow"><p class="eyebrow">AFTER THE PURCHASE</p><h1 class="page-title">Track your order</h1><p>Enter the order number from your confirmation and the email address used at checkout.</p>
<form class="track-form" method="post"><?= csrf_field() ?><label>Order number<input required name="order_number" value="<?= e($_POST['order_number']??'') ?>" placeholder="OM-261217-ABC123"></label><label>Email address<input required type="email" name="email" value="<?= e($_POST['email']??'') ?>"></label><button class="button button-dark">Find order</button></form>
<?php if($error): ?><p class="error-msg"><?= e($error) ?></p><?php endif; ?>
<?php if($order): ?><div class="order-result"><div><p class="eyebrow">ORDER <?= e($order['order_number']) ?></p><h2><?= e(ucwords($order['status'])) ?></h2></div><strong><?= money($order['total']) ?></strong><p>Placed <?= e($order['created_at']) ?> · <?= e($order['customer_name']) ?></p>
<?php if($order['status']==='pending'): ?><form method="post" action="<?= e(url('cancel_order.php')) ?>" onsubmit="return confirm('Cancel this order?')"><?= csrf_field() ?><input type="hidden" name="order_number" value="<?= e($order['order_number']) ?>"><input type="hidden" name="email" value="<?= e($order['email']) ?>"><button class="text-button danger">Cancel this order</button></form><?php else: ?><p class="muted">This order can no longer be cancelled online.</p><?php endif; ?></div><?php endif; ?>
</section><?php render_footer(); ?>
