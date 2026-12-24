<?php require __DIR__ . '/../layout/header.php'; ?>
<h1>จัดการคำสั่งซื้อ</h1>
<div class="table-wrap"><table>
    <thead><tr><th>#</th><th>ลูกค้า</th><th>สินค้า</th><th>ยอด</th><th>สถานะ</th><th>อัปเดต</th></tr></thead>
    <tbody><?php foreach ($orders as $order): ?>
        <tr>
            <td><?= e($order['id']) ?><br><span class="muted"><?= e($order['created_at']) ?></span></td>
            <td><?= e($order['username']) ?></td><td><?= e($order['title']) ?></td>
            <td>฿<?= e(money($order['amount'])) ?></td><td><?= e($order['status']) ?></td>
            <td><?php if (!in_array($order['status'], ['completed', 'cancelled'], true)): ?>
                <form method="post" action="/admin/orders/status">
                    <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= e($order['id']) ?>">
                    <select name="status">
                        <?php if ($order['status'] === 'pending_payment'): ?><option value="paid">ยืนยันชำระแล้ว</option><?php endif; ?>
                        <?php if ($order['status'] === 'paid'): ?><option value="completed">ส่งมอบแล้ว</option><?php endif; ?>
                        <?php if ($order['status'] === 'pending_payment'): ?><option value="cancelled">ยกเลิก</option><?php endif; ?>
                    </select>
                    <button type="submit">บันทึก</button>
                </form>
            <?php endif; ?></td>
        </tr>
    <?php endforeach; ?></tbody>
</table></div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
