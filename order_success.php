<?php
require_once __DIR__ . '/app/functions.php';
$o=$_SESSION['last_order']??null;render_header('Order received');
?>
<section class="section-wrap success-page"><div class="success-mark">✓</div><p class="eyebrow">THANK YOU FOR YOUR ORDER</p><h1>Consider it<br><em>well chosen.</em></h1>
<p>Your order has been saved. Keep your order number to check its progress or cancel while it is pending.</p>
<?php if($o): ?><div class="order-number"><?= e($o['number']) ?></div><a class="button button-dark" href="<?= e(url('track_order.php?order='.urlencode($o['number']))) ?>">Track your order</a><?php endif; ?>
<a class="subtle-link" href="<?= e(url()) ?>">Continue exploring</a></section><?php render_footer(); ?>
