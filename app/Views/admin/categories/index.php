<?php require __DIR__ . '/../../layout/header.php'; ?>
<h1>จัดการหมวดหมู่</h1>
<section class="panel">
    <form method="post" action="/admin/categories">
        <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
        <label for="name">ชื่อหมวดหมู่</label>
        <input id="name" name="name" maxlength="100" required>
        <p><button type="submit">เพิ่มหมวดหมู่</button></p>
    </form>
</section>
<div class="table-wrap">
    <table><thead><tr><th>ชื่อ</th><th>การจัดการ</th></tr></thead><tbody>
    <?php foreach ($categories as $category): ?>
        <tr><td><?= e($category['name']) ?></td><td>
            <form method="post" action="/admin/categories/delete" onsubmit="return confirm('ลบหมวดหมู่นี้?')">
                <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= e($category['id']) ?>">
                <button class="button-muted" type="submit">ลบ</button>
            </form>
        </td></tr>
    <?php endforeach; ?>
    </tbody></table>
</div>
<?php require __DIR__ . '/../../layout/footer.php'; ?>
