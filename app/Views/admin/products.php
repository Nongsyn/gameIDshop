<?php
$productStatusLabels = [
    'available' => 'พร้อมขาย',
    'reserved' => 'ถูกจอง',
    'sold' => 'ขายแล้ว',
    'archived' => 'นำออกจากร้าน',
];
require __DIR__ . '/../layout/header.php';
?>
<section class="admin-resource-page admin-products-page">
    <div class="admin-resource-intro">
        <span class="admin-resource-eyebrow">PRODUCT INVENTORY</span>
        <p>จัดการรายการบัญชีเกมและข้อมูลที่จะส่งมอบให้ลูกค้า</p>
    </div>

    <section class="panel admin-form-panel admin-product-create">
        <div class="admin-card-heading">
            <span class="admin-card-icon">＋</span>
            <div>
                <h2>เพิ่มสินค้าเกม</h2>
                <p>ข้อมูลส่งมอบจะถูกเก็บเป็นความลับ และแสดงแก่ผู้ซื้อเมื่อคำสั่งซื้อเสร็จสมบูรณ์</p>
            </div>
        </div>
        <form class="admin-product-form" method="post" action="/admin/products">
            <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
            <label>ชื่อสินค้า<input name="title" maxlength="160" placeholder="เช่น บัญชีเกมพร้อมใช้งาน" required></label>
            <label>หมวดหมู่<select name="category_id"><option value="0">ไม่ระบุหมวดหมู่</option>
                <?php foreach ($categories as $category): ?><option value="<?= e($category['id']) ?>"><?= e($category['name']) ?></option><?php endforeach; ?>
            </select></label>
            <label class="admin-product-description">รายละเอียด<textarea name="description" placeholder="รายละเอียดสินค้า"></textarea></label>
            <label>ราคา (บาท)<input name="price" type="number" min="0" step="0.01" placeholder="0.00" required></label>
            <label class="admin-product-delivery">ข้อมูลส่งมอบบัญชี<textarea name="delivery_details" placeholder="ข้อมูลบัญชีที่ผู้ซื้อจะได้รับ" required></textarea></label>
            <div class="admin-product-form-action"><button type="submit">บันทึกสินค้า <span aria-hidden="true">→</span></button></div>
        </form>
    </section>

    <section class="panel admin-table-panel">
        <div class="admin-table-heading">
            <div><span class="admin-resource-eyebrow">INVENTORY</span><h2>สินค้าทั้งหมด</h2></div>
            <span class="admin-table-count"><?= e(count($products)) ?> รายการ</span>
        </div>
        <?php if ($products === []): ?>
            <div class="admin-table-empty"><span>▣</span><p>ยังไม่มีสินค้าในระบบ</p></div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="admin-data-table admin-products-table">
                    <thead><tr><th>สินค้า</th><th>หมวดหมู่</th><th>ราคา</th><th>สถานะ</th><th>จัดการ</th></tr></thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <?php $statusClass = in_array($product['status'], ['available', 'reserved', 'sold', 'archived'], true) ? $product['status'] : 'unknown'; ?>
                            <tr>
                                <td><strong class="admin-product-title"><?= e($product['title']) ?></strong></td>
                                <td><?= e($product['category'] ?? 'ไม่ระบุ') ?></td>
                                <td><strong class="admin-order-amount">฿<?= e(money($product['price'])) ?></strong></td>
                                <td><span class="admin-product-status <?= e($statusClass) ?>"><?= e($productStatusLabels[$product['status']] ?? $product['status']) ?></span></td>
                                <td class="admin-product-actions">
                                    <?php if ($product['status'] === 'available'): ?>
                                        <details class="admin-edit-details">
                                            <summary>แก้ไข</summary>
                                            <form class="stack admin-product-edit-form" method="post" action="/admin/products">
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
                                                <button type="submit">บันทึกการแก้ไข</button>
                                            </form>
                                        </details>
                                        <form method="post" action="/admin/products/delete" onsubmit="return confirm('นำสินค้านี้ออกจากหน้าร้าน?')">
                                            <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                                            <input type="hidden" name="id" value="<?= e($product['id']) ?>">
                                            <button class="admin-delete-button" type="submit">นำออก</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="admin-order-closed">ไม่มีการดำเนินการ</span>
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
