<?php require __DIR__ . '/../layout/header.php'; ?>
<h1>ตรวจสอบการชำระเงิน</h1>
<p class="muted">ระบบนี้ยังไม่เชื่อม payment gateway ให้ตรวจสอบยอดโอนภายนอกก่อนเปลี่ยนสถานะเป็น paid</p>
<div class="table-wrap"><table>
    <thead><tr><th>#</th><th>ลูกค้า</th><th>สินค้า</th><th>ยอด</th><th>สถานะ</th><th>ดำเนินการ</th></tr></thead>
    <tbody><?php foreach ($orders as $order): ?>
        <?php if ($order['status'] === 'pending_payment'): ?>
            <tr><td><?= e($order['id']) ?></td><td><?= e($order['username']) ?></td><td><?= e($order['title']) ?></td>
                <td>฿<?= e(money($order['amount'])) ?></td><td><?= e($order['status']) ?></td>
                <td><form method="post" action="/admin/orders/status">
                    <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= e($order['id']) ?>">
                    <input type="hidden" name="status" value="paid">
                    <button type="submit">ยืนยันชำระเงิน</button>
                </form></td></tr>
        <?php endif; ?>
    <?php endforeach; ?></tbody>
</table></div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
