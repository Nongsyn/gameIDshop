<?php
$pendingOrders = array_values(array_filter(
    $orders,
    static fn (array $order): bool => $order['status'] === 'pending_payment'
));
$pendingTotal = array_sum(array_map(
    static fn (array $order): float => (float) $order['amount'],
    $pendingOrders
));
$verifiedCount = count(array_filter(
    $orders,
    static fn (array $order): bool => in_array($order['status'], ['paid', 'completed'], true)
));
require __DIR__ . '/../layout/header.php';
?>
<section class="payments-page">
    <div class="payments-intro">
        <div class="payments-intro-icon">฿</div>
        <div>
            <span class="payments-eyebrow">PAYMENT CENTER</span>
            <h2>ตรวจสอบและยืนยันยอดชำระ</h2>
            <p>ตรวจสอบยอดโอนจากภายนอกก่อนยืนยันคำสั่งซื้อในระบบ</p>
        </div>
    </div>

    <div class="payments-stats">
        <article class="payments-stat-card">
            <span class="payments-stat-icon waiting">◷</span>
            <div><small>รายการรอตรวจสอบ</small><strong><?= e(count($pendingOrders)) ?></strong></div>
        </article>
        <article class="payments-stat-card">
            <span class="payments-stat-icon amount">฿</span>
            <div><small>ยอดรวมที่รอตรวจสอบ</small><strong>฿<?= e(money($pendingTotal)) ?></strong></div>
        </article>
        <article class="payments-stat-card">
            <span class="payments-stat-icon done">✓</span>
            <div><small>ยืนยันชำระแล้ว</small><strong><?= e($verifiedCount) ?></strong></div>
        </article>
    </div>

    <aside class="payments-manual-note">
        <span class="payments-note-icon">i</span>
        <p><strong>ตรวจสอบด้วยตนเอง</strong> ระบบยังไม่เชื่อมต่อ Payment Gateway กรุณาตรวจสอบหลักฐานหรือยอดโอนภายนอกก่อนกดยืนยัน</p>
    </aside>

    <section class="payments-list panel">
        <div class="payments-list-heading">
            <div>
                <span class="payments-eyebrow">NEEDS REVIEW</span>
                <h2>รายการรอตรวจสอบ</h2>
            </div>
            <span class="payments-count"><?= e(count($pendingOrders)) ?> รายการ</span>
        </div>

        <?php if ($pendingOrders === []): ?>
            <div class="payments-empty">
                <span class="payments-empty-icon">✓</span>
                <h3>ไม่มีรายการค้างตรวจสอบ</h3>
                <p>เมื่อมีคำสั่งซื้อรอยืนยันชำระเงิน รายการจะแสดงที่นี่</p>
            </div>
        <?php else: ?>
            <div class="table-wrap payments-table-wrap">
                <table class="payments-table">
                    <thead>
                        <tr>
                            <th>คำสั่งซื้อ</th>
                            <th>ลูกค้า</th>
                            <th>สินค้า</th>
                            <th>ยอดชำระ</th>
                            <th>สถานะ</th>
                            <th>ดำเนินการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingOrders as $order): ?>
                            <tr>
                                <td>
                                    <strong class="payments-order-id">#<?= e($order['id']) ?></strong>
                                    <small class="payments-date"><?= e($order['created_at']) ?></small>
                                </td>
                                <td><span class="payments-customer"><?= e($order['username']) ?></span></td>
                                <td><?= e($order['title']) ?></td>
                                <td><strong class="payments-amount">฿<?= e(money($order['amount'])) ?></strong></td>
                                <td><span class="payments-status"><span></span> รอยืนยัน</span></td>
                                <td>
                                    <form method="post" action="/admin/orders/status">
                                        <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                                        <input type="hidden" name="id" value="<?= e($order['id']) ?>">
                                        <input type="hidden" name="status" value="paid">
                                        <button class="payments-confirm-button" type="submit">ยืนยันชำระ <span aria-hidden="true">→</span></button>
                                    </form>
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
