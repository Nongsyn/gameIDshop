<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="panel" style="max-width: 480px; margin: auto">
    <h1>เข้าสู่ระบบ</h1>
    <?php if (isset($error)): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="/login">
        <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
        <label for="username">ชื่อผู้ใช้</label>
        <input id="username" name="username" autocomplete="username" required>
        <label for="password">รหัสผ่าน</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required>
        <p><button type="submit">เข้าสู่ระบบ</button></p>
    </form>
    <p>ยังไม่มีบัญชี? <a href="/register">สมัครสมาชิก</a></p>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
