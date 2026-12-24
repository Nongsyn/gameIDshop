<?php
$orderStatusLabels = [
    'pending_payment' => 'รอชำระเงิน',
    'paid' => 'ชำระแล้ว',
    'completed' => 'ส่งมอบแล้ว',
    'cancelled' => 'ยกเลิก',
];
require __DIR__ . '/../layout/header.php';
?>
<section class="admin-resource-page">
    <div class="admin-resource-intro">
        <span class="admin-resource-eyebrow">ORDER OPERATIONS</span>
        <p>ติดตามสถานะและจัดการคำสั่งซื้อทั้งหมดของร้าน</p>
    </div>

    <section class="panel admin-table-panel">
        <div class="admin-table-heading">
            <div><span class="admin-resource-eyebrow">ALL ORDERS</span><h2>รายการคำสั่งซื้อ</h2></div>
            <span class="admin-table-count"><?= e(count($orders)) ?> รายการ</span>
        </div>
        <?php if ($orders === []): ?>
            <div class="admin-table-empty"><span>≡</span><p>ยังไม่มีคำสั่งซื้อ</p></div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="admin-data-table admin-orders-table">
                    <thead><tr><th>รายการ</th><th>ลูกค้า</th><th>สินค้า</th><th>ยอดชำระ</th><th>สถานะ</th><th>อัปเดตสถานะ</th></tr></thead>
                    <tbody>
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
                            <tr>
                                <td><strong>#<?= e($order['id']) ?></strong><small class="admin-table-subtext"><?= e($order['created_at']) ?></small></td>
                                <td><?= e($order['username']) ?></td>
                                <td><?= e($order['title']) ?></td>
                                <td><strong class="admin-order-amount">฿<?= e(money($order['amount'])) ?></strong></td>
                                <td><span class="admin-order-status <?= e($statusClass) ?>"><?= e($orderStatusLabels[$order['status']] ?? $order['status']) ?></span></td>
                                <td>
                                    <?php if (!in_array($order['status'], ['completed', 'cancelled'], true)): ?>
                                        <form method="post" action="/admin/orders/status" class="admin-order-action">
                                            <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                                            <input type="hidden" name="id" value="<?= e($order['id']) ?>">
                                            <select name="status" aria-label="สถานะใหม่สำหรับคำสั่งซื้อ #<?= e($order['id']) ?>">
                                                <?php if ($order['status'] === 'pending_payment'): ?><option value="paid">ยืนยันชำระแล้ว</option><?php endif; ?>
                                                <?php if ($order['status'] === 'paid'): ?><option value="completed">ส่งมอบแล้ว</option><?php endif; ?>
                                                <?php if ($order['status'] === 'pending_payment'): ?><option value="cancelled">ยกเลิก</option><?php endif; ?>
                                            </select>
                                            <button type="submit">บันทึก</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="admin-order-closed">ดำเนินการแล้ว</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
