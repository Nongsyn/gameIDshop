<?php require __DIR__ . '/../layout/header.php'; ?>
<h1>รายการไอดีเกม</h1>
<?php if ($products === []): ?>
    <section class="panel"><p>ยังไม่มีสินค้าพร้อมขาย</p></section>
<?php else: ?>
    <div class="grid">
        <?php foreach ($products as $product): ?>
            <article class="product-card">
                <p class="muted"><?= e($product['category'] ?? 'ไม่ระบุหมวดหมู่') ?></p>
                <h2><?= e($product['title']) ?></h2>
                <p><?= nl2br(e($product['description'])) ?></p>
                <p class="price">฿<?= e(money($product['price'])) ?></p>
                <?php if ($currentUser !== null && $currentUser['role'] === 'customer'): ?>
                    <form method="post" action="/orders">
                        <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                        <input type="hidden" name="product_id" value="<?= e($product['id']) ?>">
                        <button type="submit">สั่งซื้อ</button>
                    </form>
                <?php elseif ($currentUser === null): ?>
                    <a class="button" href="/login">เข้าสู่ระบบเพื่อสั่งซื้อ</a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
