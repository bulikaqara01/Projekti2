<?php
require_once __DIR__ . '/app/functions.php';
$category = trim($_GET['category'] ?? '');
$search = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM products WHERE active = 1";
$params = [];
if ($category !== '') { $sql .= " AND category = ?"; $params[] = $category; }
if ($search !== '') { $sql .= " AND (name LIKE ? OR description LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql .= " ORDER BY featured DESC, created_at DESC";
$stmt = db()->prepare($sql); $stmt->execute($params); $products = $stmt->fetchAll();
render_header('A wardrobe of modern classics');
?>
<section class="hero">
 <div class="hero-image hero-left"></div><div class="hero-image hero-center"></div><div class="hero-image hero-right"></div>
 <div class="hero-copy"><p class="eyebrow">THE FALL / WINTER EDIT · 2027</p><h1>Elegance is<br><em>never</em> loud.</h1>
 <p>Timeless pieces. Exceptional details.<br>A new perspective on everyday dressing.</p>
 <a class="button button-light" href="#collection">Discover the collection</a></div>
 <div class="hero-index">01 — 04 <span>SCROLL TO EXPLORE ↓</span></div>
</section>
<section class="intro section-wrap"><p class="eyebrow">THE ART OF LESS</p><h2>Buy less. Choose well.<br><em>Make it last.</em></h2><p>A considered collection of clothing, footwear, timepieces and fragrance — selected for the life you lead.</p></section>
<section class="collection section-wrap" id="collection">
 <div class="section-heading"><div><p class="eyebrow">CURATED FOR YOU</p><h2><?= $category ? e($category) : 'The collection' ?></h2></div>
 <form class="search-form" method="get"><input name="q" value="<?= e($search) ?>" placeholder="Search the collection"><button aria-label="Search">⌕</button></form></div>
 <div class="category-pills"><a class="<?= !$category?'selected':'' ?>" href="<?= e(url()) ?>">All pieces</a><?php foreach(['Clothing','Shoes','Watches','Perfumes'] as $cat): ?><a class="<?= $category===$cat?'selected':'' ?>" href="<?= e(url('index.php?category='.urlencode($cat))) ?>"><?= e($cat) ?></a><?php endforeach; ?></div>
 <div class="product-grid">
 <?php foreach($products as $p): ?><article class="product-card"><a class="product-photo" href="<?= e(url('product.php?id='.$p['id'])) ?>"><img src="<?= e(product_image($p['image'])) ?>" alt="<?= e($p['name']) ?>"><span>DISCOVER</span></a><div class="product-meta"><div><p><?= e($p['category']) ?></p><h3><a href="<?= e(url('product.php?id='.$p['id'])) ?>"><?= e($p['name']) ?></a></h3></div><strong><?= money($p['price']) ?></strong></div></article><?php endforeach; ?>
 <?php if(!$products): ?><p class="empty-state">No pieces found. Try another search or category.</p><?php endif; ?>
 </div>
</section>
<section class="quote-band"><p class="eyebrow">A PERSONAL UNIFORM</p><h2>Style is what remains<br>when trends move on.</h2></section>
<?php render_footer(); ?>
