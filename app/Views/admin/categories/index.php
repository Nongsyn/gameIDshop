<?php require __DIR__ . '/../../layout/header.php'; ?>
<section class="admin-resource-page">
    <div class="admin-resource-intro">
        <span class="admin-resource-eyebrow">CATALOG SETTINGS</span>
        <p>จัดกลุ่มสินค้าเพื่อช่วยให้ลูกค้าเลือกชมบัญชีเกมได้สะดวกขึ้น</p>
    </div>

    <div class="admin-resource-grid">
        <section class="panel admin-form-panel">
            <div class="admin-card-heading">
                <span class="admin-card-icon">＋</span>
                <div><h2>เพิ่มหมวดหมู่</h2><p>สร้างหมวดหมู่ใหม่สำหรับสินค้า</p></div>
            </div>
            <form method="post" action="/admin/categories" class="admin-inline-create">
                <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                <label for="name">ชื่อหมวดหมู่</label>
                <input id="name" name="name" maxlength="100" placeholder="เช่น เกมมือถือ" required>
                <button type="submit">เพิ่มหมวดหมู่ <span aria-hidden="true">→</span></button>
            </form>
        </section>

        <section class="panel admin-table-panel">
            <div class="admin-table-heading">
                <div><span class="admin-resource-eyebrow">YOUR CATEGORIES</span><h2>หมวดหมู่ทั้งหมด</h2></div>
                <span class="admin-table-count"><?= e(count($categories)) ?> หมวดหมู่</span>
            </div>
            <?php if ($categories === []): ?>
                <div class="admin-table-empty"><span>◫</span><p>ยังไม่มีหมวดหมู่</p></div>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="admin-data-table">
                        <thead><tr><th>ชื่อหมวดหมู่</th><th>จัดการ</th></tr></thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><span class="admin-category-name"><span>◫</span><?= e($category['name']) ?></span></td>
                                    <td>
                                        <form method="post" action="/admin/categories/delete" onsubmit="return confirm('ลบหมวดหมู่นี้?')">
                                            <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                                            <input type="hidden" name="id" value="<?= e($category['id']) ?>">
                                            <button class="admin-delete-button" type="submit">ลบหมวดหมู่</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
</section>
<?php require __DIR__ . '/../../layout/footer.php'; ?>
