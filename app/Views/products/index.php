<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="catalog-page">
    <header class="catalog-heading">
        <div>
            <span class="store-eyebrow">GAMEIDSHOP CATALOG</span>
            <h1>เลือกบัญชีเกมที่ใช่</h1>
            <p>เลือกชมบัญชีเกมที่พร้อมขายและดูรายละเอียดก่อนสั่งซื้อ</p>
        </div>
        <span class="catalog-count"><?= e(count($products)) ?> รายการ</span>
    </header>
<?php if ($products === []): ?>
    <div class="store-empty-state">
        <span class="store-empty-icon">▣</span>
        <h3>ยังไม่มีสินค้าพร้อมขาย</h3>
        <p>ขณะนี้ยังไม่มีบัญชีเกมในรายการ ลองกลับมาเลือกชมอีกครั้งภายหลัง</p>
        <a href="/" class="store-secondary-button">กลับหน้าแรก</a>
    </div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($products as $product): ?>
            <article class="product-card store-product-card">
                <p class="store-product-category"><?= e($product['category'] ?? 'ไม่ระบุหมวดหมู่') ?></p>
                <h2><?= e($product['title']) ?></h2>
                <p class="store-product-description"><?= nl2br(e($product['description'])) ?></p>
                <div class="store-product-footer">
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
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
