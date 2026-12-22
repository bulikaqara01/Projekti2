<?php
require_once __DIR__ . '/app/functions.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM products WHERE id=? AND active=1"); $stmt->execute([$id]); $p=$stmt->fetch();
if(!$p){ http_response_code(404); render_header('Piece not found'); echo '<section class="section-wrap"><h1>Piece not found</h1><a href="'.e(url()).'">Return to collection</a></section>'; render_footer(); exit; }
render_header($p['name']);
?>
<section class="product-detail section-wrap">
 <div class="detail-image"><img src="<?= e(product_image($p['image'])) ?>" alt="<?= e($p['name']) ?>"></div>
 <div class="detail-info"><p class="eyebrow"><?= e($p['category']) ?> · THE COLLECTION</p><h1><?= e($p['name']) ?></h1><div class="detail-price"><?= money($p['price']) ?></div><p><?= nl2br(e($p['description'])) ?></p>
 <p class="stock-note"><?= $p['stock']>0 ? 'IN STOCK · '.$p['stock'].' AVAILABLE' : 'CURRENTLY UNAVAILABLE' ?></p>
 <?php if($p['stock']>0): ?><form method="post" action="<?= e(url('cart.php')) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><label>Quantity</label><input class="qty-input" type="number" name="quantity" min="1" max="<?= (int)$p['stock'] ?>" value="1"><button class="button button-dark">Add to bag</button></form><?php endif; ?>
 <div class="detail-promise">Complimentary delivery over €120<br>Thoughtfully selected. Made to be worn.</div></div>
</section>
<?php render_footer(); ?>
