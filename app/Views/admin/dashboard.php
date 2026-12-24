<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="admin-welcome">
    <div>
        <span class="admin-welcome-label">ข้อมูลสรุปวันนี้</span>
        <h2>ยินดีต้อนรับกลับมา</h2>
        <p>ตรวจสอบยอดขาย สินค้า และคำสั่งซื้อทั้งหมดได้จากหน้านี้</p>
    </div>
    <a class="button" href="/admin/products">+ เพิ่มสินค้าใหม่</a>
</section>
<section class="admin-stat-grid">
    <article class="admin-stat-card purple">
        <div class="admin-stat-icon">▣</div>
        <div><span>สินค้าพร้อมขาย</span><strong><?= e($stats['products']) ?></strong></div>
        <a href="/admin/products">จัดการสินค้า →</a>
    </article>
    <article class="admin-stat-card orange">
        <div class="admin-stat-icon">฿</div>
        <div><span>รอตรวจชำระเงิน</span><strong><?= e($stats['orders']) ?></strong></div>
        <a href="/admin/payments">ตรวจสอบรายการ →</a>
    </article>
    <article class="admin-stat-card blue">
        <div class="admin-stat-icon">◎</div>
        <div><span>ลูกค้าทั้งหมด</span><strong><?= e($stats['users']) ?></strong></div>
        <a href="/admin/users">ดูผู้ใช้งาน →</a>
    </article>
    <article class="admin-stat-card green">
        <div class="admin-stat-icon">↗</div>
        <div><span>ยอดขายที่ยืนยันแล้ว</span><strong>฿<?= e(money($stats['sales'])) ?></strong></div>
        <a href="/admin/orders">ดูคำสั่งซื้อ →</a>
    </article>
</section>
<section class="admin-section-grid">
    <article class="admin-panel">
        <div class="admin-panel-heading"><div><span>การจัดการ</span><h2>เมนูด่วน</h2></div></div>
        <div class="admin-shortcuts">
            <a href="/admin/categories"><span>◫</span><strong>หมวดหมู่</strong><small>จัดการประเภทสินค้า</small></a>
            <a href="/admin/products"><span>▣</span><strong>สินค้า</strong><small>เพิ่มหรือแก้ไขสินค้า</small></a>
            <a href="/admin/orders"><span>≡</span><strong>คำสั่งซื้อ</strong><small>อัปเดตสถานะออเดอร์</small></a>
            <a href="/admin/payments"><span>฿</span><strong>การชำระเงิน</strong><small>ยืนยันยอดโอน</small></a>
        </div>
    </article>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
