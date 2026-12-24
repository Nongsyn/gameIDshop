<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="store-hero">
    <div class="store-hero-content">
        <span class="store-eyebrow"><span></span> GAMEIDSHOP · GAME ACCOUNT STORE</span>
        <h1>เริ่มต้นการผจญภัย<br><span>ในแบบของคุณ</span></h1>
        <p><?= e($description) ?> เลือกชมสินค้าและสั่งซื้อได้ง่าย ๆ ในที่เดียว</p>
        <div class="store-hero-actions">
            <a href="/products" class="button">เลือกดูสินค้า <span aria-hidden="true">→</span></a>
            <?php if ($currentUser === null): ?>
                <a href="/register" class="store-secondary-button">สมัครสมาชิก</a>
            <?php else: ?>
                <a href="/orders" class="store-secondary-button">ดูคำสั่งซื้อของฉัน</a>
            <?php endif; ?>
        </div>
        <div class="store-hero-count">
            <span class="store-count-icon">▣</span>
            <span><strong><?= e(count($products)) ?></strong><small>บัญชีพร้อมขาย</small></span>
        </div>
    </div>
    <div class="store-hero-art" aria-hidden="true">
        <div class="store-art-glow"></div>
        <div class="store-art-ring store-art-ring-one"></div>
        <div class="store-art-ring store-art-ring-two"></div>
        <div class="store-art-card">
            <span class="store-art-card-mark">G</span>
            <span class="store-art-card-label">YOUR NEXT GAME</span>
            <strong>STARTS HERE</strong>
            <span class="store-art-card-line"></span>
            <small>GAMEIDSHOP</small>
        </div>
        <span class="store-art-spark store-art-spark-one">✦</span>
        <span class="store-art-spark store-art-spark-two">✧</span>
    </div>
</section>
<section class="store-products-section">
    <div class="store-section-heading">
        <div>
            <span class="store-eyebrow">THE COLLECTION</span>
            <h2>สินค้าพร้อมขาย</h2>
            <p>เลือกบัญชีเกมที่ใช่สำหรับคุณ</p>
        </div>
        <a class="store-view-all" href="/products">ดูสินค้าทั้งหมด <span aria-hidden="true">→</span></a>
    </div>
<?php if ($products === []): ?>
    <div class="store-empty-state">
        <span class="store-empty-icon">▣</span>
        <h3>ยังไม่มีสินค้าพร้อมขาย</h3>
        <p>ขณะนี้ยังไม่มีบัญชีเกมในรายการ ลองกลับมาเลือกชมอีกครั้งภายหลัง</p>
        <a href="/products" class="store-secondary-button">ไปหน้าสินค้า</a>
    </div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($products as $product): ?>
            <article class="product-card store-product-card">
                <p class="store-product-category"><?= e($product['category'] ?? 'ไม่ระบุหมวดหมู่') ?></p>
                <h3><?= e($product['title']) ?></h3>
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
