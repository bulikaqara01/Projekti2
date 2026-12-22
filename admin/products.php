<?php
require_once __DIR__ . '/../app/functions.php';
require_admin();

$products = db()->query(
    "SELECT id, name, category, price, stock, image, featured, active, created_at
     FROM products
     ORDER BY created_at DESC, id DESC"
)->fetchAll();

render_header('Manage products');
?>
<section class="section-wrap page-section">
    <div class="admin-top">
        <div>
            <p class="eyebrow">CATALOGUE MANAGEMENT</p>
            <h1 class="page-title">Products</h1>
        </div>
        <div>
            <a class="text-button" href="<?= e(url('admin/index.php')) ?>">&larr; Dashboard</a>
            <a class="button button-dark" href="<?= e(url('admin/product_form.php')) ?>">Add product</a>
        </div>
    </div>

    <?php if (!$products): ?>
        <div class="empty-state">
            <h2>No products yet</h2>
            <p>Add the first piece to your collection.</p>
            <a class="button button-dark" href="<?= e(url('admin/product_form.php')) ?>">Add product</a>
        </div>
    <?php else: ?>
        <div class="admin-product-grid">
            <?php foreach ($products as $product): ?>
                <article class="admin-product-card">
                    <div class="admin-product-image">
                        <img src="<?= e(product_image($product['image'])) ?>" alt="<?= e($product['name']) ?>">
                        <?php if ($product['featured']): ?><span>FEATURED</span><?php endif; ?>
                    </div>
                    <p class="eyebrow"><?= e($product['category']) ?></p>
                    <h2><?= e($product['name']) ?></h2>
                    <div class="admin-product-details">
                        <strong><?= money($product['price']) ?></strong>
                        <span class="status <?= (int)$product['stock'] === 0 ? 'danger' : '' ?>">
                            <?= (int)$product['stock'] ?> in stock
                        </span>
                    </div>
                    <p class="muted"><?= $product['active'] ? 'Visible in store' : 'Hidden from store' ?></p>
                    <div class="admin-product-actions">
                        <a class="text-button" href="<?= e(url('admin/product_form.php?id=' . (int)$product['id'])) ?>">Edit</a>
                        <form class="inline-form" method="post" action="<?= e(url('admin/product_delete.php')) ?>" onsubmit="return confirm('Delete this product?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                            <button class="text-button danger" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php render_footer(); ?>
