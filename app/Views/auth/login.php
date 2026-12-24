<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="auth-card auth-card-login">
    <div class="auth-card-heading">
        <span class="auth-card-icon">↗</span>
        <span class="auth-eyebrow">WELCOME BACK</span>
        <h1>เข้าสู่ระบบ</h1>
        <p>เข้าสู่บัญชี GameIDShop เพื่อจัดการคำสั่งซื้อของคุณ</p>
    </div>
    <?php if (isset($error)): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="/login" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
        <label for="username">ชื่อผู้ใช้</label>
        <input id="username" name="username" autocomplete="username" placeholder="กรอกชื่อผู้ใช้" required>
        <label for="password">รหัสผ่าน</label>
        <input id="password" type="password" name="password" autocomplete="current-password" placeholder="กรอกรหัสผ่าน" required>
        <button type="submit">เข้าสู่ระบบ <span aria-hidden="true">→</span></button>
    </form>
    <p class="auth-switch">ยังไม่มีบัญชี? <a href="/register">สมัครสมาชิก</a></p>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
