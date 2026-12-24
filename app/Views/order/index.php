<?php require __DIR__ . '/../layout/header.php'; ?>
<h1>คำสั่งซื้อของฉัน</h1>
<?php if ($orders === []): ?>
    <section class="panel"><p>ยังไม่มีคำสั่งซื้อ <a href="/products">เลือกดูสินค้า</a></p></section>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <article class="panel" style="margin-bottom: 16px">
            <h2>คำสั่งซื้อ #<?= e($order['id']) ?> — <?= e($order['title']) ?></h2>
            <p>ยอดชำระ: ฿<?= e(money($order['amount'])) ?></p>
            <p>สถานะ: <?= e($order['status']) ?> · <?= e($order['created_at']) ?></p>
            <?php if ($order['delivery_details'] !== null): ?>
                <h3>ข้อมูลบัญชีเกม</h3>
                <pre><?= e($order['delivery_details']) ?></pre>
            <?php elseif ($order['status'] === 'pending_payment'): ?>
                <p class="muted">กรุณาติดต่อร้านเพื่อชำระเงิน แอดมินจะยืนยันรายการให้</p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
