<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function money(float|string $amount): string {
    return CURRENCY . number_format((float)$amount, 2);
}
function url(string $path = ''): string {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}
function redirect(string $path): never {
    header('Location: ' . url($path));
    exit;
}
function is_admin(): bool {
    return !empty($_SESSION[ADMIN_SESSION_KEY]);
}
function require_admin(): void {
    if (!is_admin()) redirect('admin/login.php');
}
function cart_count(): int {
    return array_sum($_SESSION['cart'] ?? []);
}
function cart_items(): array {
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) return [];
    $ids = array_values(array_filter(array_map('intval', array_keys($cart))));
    if (!$ids) return [];
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT * FROM products WHERE id IN ($marks) AND active = 1");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();
    foreach ($rows as &$row) {
        $row['quantity'] = max(1, (int)($cart[$row['id']] ?? 1));
        $row['line_total'] = $row['price'] * $row['quantity'];
    }
    return $rows;
}
function cart_total(): float {
    return array_sum(array_map(fn($item) => (float)$item['line_total'], cart_items()));
}
function product_image(?string $image): string {
    return $image ?: 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=900&q=85';
}
function render_header(string $title = 'Modern heritage, made to last'): void { ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | <?= APP_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head><body>
<div class="announcement">COMPLIMENTARY DELIVERY ON ORDERS OVER €120 <span>✦</span> A MORE CONSIDERED WARDROBE</div>
<header class="site-header">
  <a class="wordmark" href="<?= e(url()) ?>">OLD MONEY<span>EST. 2026 · KOSOVO</span></a>
  <button class="menu-toggle" aria-label="Open menu">☰</button>
  <nav class="main-nav">
    <a href="<?= e(url()) ?>">Home</a><a href="<?= e(url('index.php?category=Clothing')) ?>">Clothing</a>
    <a href="<?= e(url('index.php?category=Shoes')) ?>">Shoes</a><a href="<?= e(url('index.php?category=Watches')) ?>">Watches</a>
    <a href="<?= e(url('index.php?category=Perfumes')) ?>">Fragrance</a>
  </nav>
  <div class="header-actions"><a href="<?= e(url('track_order.php')) ?>">Track order</a><a class="bag-link" href="<?= e(url('cart.php')) ?>">Bag <span><?= cart_count() ?></span></a></div>
</header>
<main>
<?php }
function render_footer(): void { ?>
</main>
<footer class="footer">
 <div><a class="wordmark footer-mark" href="<?= e(url()) ?>">OLD MONEY<span>EST. 2026 · KOSOVO</span></a><p>Quiet confidence. Considered essentials.</p></div>
 <div><strong>Explore</strong><a href="<?= e(url()) ?>">Shop collection</a><a href="<?= e(url('track_order.php')) ?>">Track an order</a></div>
 <div><strong>Information</strong><span>Pristina, Kosovo</span><span>Support: support@oldmoney.local</span><span>Mon–Sat · 09:00–18:00</span></div>
 <div class="copyright">© <?= date('Y') ?> OLD MONEY. Designed with intention.</div>
</footer>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body></html>
<?php }
