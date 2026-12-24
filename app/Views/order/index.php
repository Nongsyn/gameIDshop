<?php
$activeOrderCount = count(array_filter(
    $orders,
    static fn (array $order): bool => in_array($order['status'], ['pending_payment', 'paid'], true)
));
$completedOrderCount = count(array_filter(
    $orders,
    static fn (array $order): bool => $order['status'] === 'completed'
));
$orderStatusLabels = [
    'pending_payment' => 'รอตรวจสอบการชำระ',
    'paid' => 'ชำระแล้ว · รอส่งมอบ',
    'completed' => 'ส่งมอบแล้ว',
    'cancelled' => 'ยกเลิก',
];
require __DIR__ . '/../layout/header.php';
?>
<section class="customer-orders-page">
    <header class="customer-page-heading">
        <div>
            <span class="store-eyebrow">YOUR ACCOUNT</span>
            <h1>คำสั่งซื้อของฉัน</h1>
            <p>ติดตามสถานะการสั่งซื้อและดูข้อมูลส่งมอบบัญชีของคุณ</p>
        </div>
        <a class="button" href="/products">เลือกดูสินค้า <span aria-hidden="true">→</span></a>
    </header>

    <div class="customer-order-stats">
        <article><span>ทั้งหมด</span><strong><?= e(count($orders)) ?></strong></article>
        <article><span>กำลังดำเนินการ</span><strong><?= e($activeOrderCount) ?></strong></article>
        <article><span>ส่งมอบแล้ว</span><strong><?= e($completedOrderCount) ?></strong></article>
    </div>

    <?php if ($orders === []): ?>
        <section class="customer-empty-state">
            <span class="customer-empty-icon">≡</span>
            <h2>ยังไม่มีคำสั่งซื้อ</h2>
            <p>เมื่อคุณสั่งซื้อสินค้า รายการและสถานะจะแสดงอยู่ที่นี่</p>
            <a class="button" href="/products">เลือกดูบัญชีเกม</a>
        </section>
    <?php else: ?>
        <div class="customer-order-list">
            <?php foreach ($orders as $order): ?>
                <?php
                $statusClass = match ($order['status']) {
                    'pending_payment' => 'pending',
                    'paid' => 'paid',
                    'completed' => 'completed',
                    'cancelled' => 'cancelled',
                    default => 'unknown',
                };
                ?>
                <article class="customer-order-card">
                    <header class="customer-order-card-header">
                        <div>
                            <span class="customer-order-number">คำสั่งซื้อ #<?= e($order['id']) ?></span>
                            <small><?= e($order['created_at']) ?></small>
                        </div>
                        <span class="customer-order-status <?= e($statusClass) ?>">
                            <span></span><?= e($orderStatusLabels[$order['status']] ?? $order['status']) ?>
                        </span>
                    </header>
                    <div class="customer-order-product">
                        <span class="customer-order-product-icon">▣</span>
                        <div><small>สินค้า</small><h2><?= e($order['title']) ?></h2></div>
                        <strong>฿<?= e(money($order['amount'])) ?></strong>
                    </div>
                    <?php if ($order['delivery_details'] !== null): ?>
                        <section class="customer-delivery">
                            <h3><span>✓</span> ข้อมูลบัญชีเกม</h3>
                            <pre><?= e($order['delivery_details']) ?></pre>
                        </section>
                    <?php elseif ($order['status'] === 'pending_payment'): ?>
                        <p class="customer-order-note">กรุณาติดต่อร้านเพื่อชำระเงิน แอดมินจะยืนยันรายการให้</p>
                    <?php elseif ($order['status'] === 'paid'): ?>
                        <p class="customer-order-note">ยืนยันการชำระแล้ว กำลังดำเนินการส่งมอบบัญชี</p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
