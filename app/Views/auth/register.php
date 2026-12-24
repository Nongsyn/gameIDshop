<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="panel" style="max-width: 480px; margin: auto">
    <h1>สมัครสมาชิก</h1>
    <?php if (isset($error)): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="/register">
        <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
        <label for="username">ชื่อผู้ใช้ (a-z, 0-9, _)</label>
        <input id="username" name="username" minlength="3" maxlength="50" value="<?= e($username ?? '') ?>" autocomplete="username" required>
        <label for="password">รหัสผ่าน (อย่างน้อย 8 ตัวอักษร)</label>
        <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required>
        <label for="password_confirmation">ยืนยันรหัสผ่าน</label>
        <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
        <p><button type="submit">สมัครสมาชิก</button></p>
    </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
