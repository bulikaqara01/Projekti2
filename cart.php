<?php
require_once __DIR__ . '/app/functions.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $action=$_POST['action']??'';
 if($action==='add'){
  $id=(int)($_POST['product_id']??0); $qty=max(1,(int)($_POST['quantity']??1));
  $s=db()->prepare("SELECT stock FROM products WHERE id=? AND active=1");$s->execute([$id]);$p=$s->fetch();
  if($p && $p['stock']>0) $_SESSION['cart'][$id]=min((int)$p['stock'],($_SESSION['cart'][$id]??0)+$qty);
 } elseif($action==='update'){
  foreach(($_POST['qty']??[]) as $id=>$qty){$id=(int)$id;$qty=(int)$qty;if($qty<=0)unset($_SESSION['cart'][$id]);else $_SESSION['cart'][$id]=min(99,$qty);}
 } elseif($action==='remove'){unset($_SESSION['cart'][(int)($_POST['product_id']??0)]);}
 redirect('cart.php');
}
$items=cart_items(); render_header('Your shopping bag');
?>
<section class="section-wrap page-section"><p class="eyebrow">YOUR SELECTION</p><h1 class="page-title">Shopping bag</h1>
<?php if(!$items): ?><div class="empty-state"><h2>Your bag is waiting.</h2><p>Discover pieces that feel like you.</p><a class="button button-dark" href="<?= e(url()) ?>">Explore collection</a></div>
<?php else: ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="update"><div class="cart-layout"><div class="cart-lines">
<?php foreach($items as $it): ?><div class="cart-line"><img src="<?= e(product_image($it['image'])) ?>" alt=""><div class="cart-line-info"><p><?= e($it['category']) ?></p><h3><?= e($it['name']) ?></h3><strong><?= money($it['price']) ?></strong><div><label>Qty</label> <input type="number" name="qty[<?= (int)$it['id'] ?>]" min="0" max="<?= (int)$it['stock'] ?>" value="<?= (int)$it['quantity'] ?>"></div></div><strong><?= money($it['line_total']) ?></strong></div><?php endforeach; ?>
<button class="text-button">Update bag</button></div><aside class="summary"><h2>Order summary</h2><p><span>Subtotal</span><strong><?= money(cart_total()) ?></strong></p><p><span>Delivery</span><span>Calculated at checkout</span></p><hr><p class="total"><span>Total</span><strong><?= money(cart_total()) ?></strong></p><a class="button button-dark full" href="<?= e(url('checkout.php')) ?>">Continue to checkout</a></aside></div></form><?php endif; ?>
</section><?php render_footer(); ?>
