<?php require __DIR__ . '/../layout/header.php'; ?>
<h1>จัดการสินค้า</h1>
<section class="panel">
    <h2>เพิ่มสินค้าเกม</h2>
    <p class="muted">ข้อมูลบัญชีในช่องส่งมอบจะไม่แสดงต่อสาธารณะ และแสดงแก่ผู้ซื้อเมื่อทำเครื่องหมายคำสั่งซื้อว่าเสร็จแล้ว</p>
    <form class="stack" method="post" action="/admin/products">
        <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
        <label>ชื่อสินค้า<input name="title" maxlength="160" required></label>
        <label>หมวดหมู่<select name="category_id"><option value="0">ไม่ระบุ</option>
            <?php foreach ($categories as $category): ?><option value="<?= e($category['id']) ?>"><?= e($category['name']) ?></option><?php endforeach; ?>
        </select></label>
        <label>รายละเอียด<textarea name="description"></textarea></label>
        <label>ราคา (บาท)<input name="price" type="number" min="0" step="0.01" required></label>
        <label>ข้อมูลส่งมอบบัญชี<textarea name="delivery_details" required></textarea></label>
        <button type="submit">บันทึกสินค้า</button>
    </form>
</section>
<h2>สินค้าทั้งหมด</h2>
<div class="table-wrap"><table>
    <thead><tr><th>สินค้า</th><th>หมวดหมู่</th><th>ราคา</th><th>สถานะ</th><th></th></tr></thead>
    <tbody><?php foreach ($products as $product): ?>
        <tr>
            <td><?= e($product['title']) ?></td>
            <td><?= e($product['category'] ?? '-') ?></td>
            <td>฿<?= e(money($product['price'])) ?></td>
            <td><?= e($product['status']) ?></td>
            <td>
                <?php if ($product['status'] === 'available'): ?>
                    <details>
                        <summary>แก้ไข</summary>
                        <form class="stack" method="post" action="/admin/products">
                            <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= e($product['id']) ?>">
                            <label>ชื่อ<input name="title" maxlength="160" value="<?= e($product['title']) ?>" required></label>
                            <label>หมวดหมู่<select name="category_id"><option value="0">ไม่ระบุ</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= e($category['id']) ?>" <?= (int) $product['category_id'] === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                                <?php endforeach; ?>
                            </select></label>
                            <label>รายละเอียด<textarea name="description"><?= e($product['description']) ?></textarea></label>
                            <label>ราคา<input name="price" type="number" min="0" step="0.01" value="<?= e($product['price']) ?>" required></label>
                            <label>ข้อมูลส่งมอบ<textarea name="delivery_details" required><?= e($product['delivery_details']) ?></textarea></label>
                            <button type="submit">บันทึก</button>
                        </form>
                    </details>
                    <form method="post" action="/admin/products/delete" onsubmit="return confirm('นำสินค้านี้ออกจากหน้าร้าน?')">
                        <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= e($product['id']) ?>">
                        <button class="button-muted" type="submit">นำออกจากร้าน</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?></tbody>
</table></div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
