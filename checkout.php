<?php
require_once __DIR__ . '/app/functions.php';
$items=cart_items(); if(!$items) redirect('cart.php');
render_header('Secure checkout');
?>
<section class="section-wrap page-section"><p class="eyebrow">ALMOST YOURS</p><h1 class="page-title">Checkout</h1>
<div class="cart-layout checkout-layout"><form class="checkout-form" method="post" action="<?= e(url('place_order.php')) ?>"><?= csrf_field() ?>
<h2>Contact & delivery</h2><div class="form-grid">
<label>Full name<input required name="customer_name" maxlength="120" autocomplete="name"></label>
<label>Email address<input required type="email" name="email" maxlength="190" autocomplete="email"></label>
<label>Phone number<input required name="phone" maxlength="30" autocomplete="tel"></label>
<label>City<input required name="city" maxlength="100" autocomplete="address-level2"></label>
<label class="wide">Street address<input required name="address" maxlength="255" autocomplete="street-address"></label>
<label>Postal code<input name="postal_code" maxlength="20"></label>
<label>Payment method<select name="payment_method"><option value="cash_on_delivery">Cash on delivery</option><option value="bank_transfer">Bank transfer</option></select></label>
</div><label>Order note (optional)<textarea name="note" rows="3" maxlength="500"></textarea></label><button class="button button-dark full">Place order</button></form>
<aside class="summary"><h2>Your order</h2><?php foreach($items as $it): ?><p><span><?= e($it['name']) ?> × <?= (int)$it['quantity'] ?></span><strong><?= money($it['line_total']) ?></strong></p><?php endforeach; ?><hr><p class="total"><span>Total</span><strong><?= money(cart_total()) ?></strong></p><small>Your order is saved securely in our store database.</small></aside></div>
</section><?php render_footer(); ?>
