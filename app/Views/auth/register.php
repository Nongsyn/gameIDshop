<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="auth-card auth-card-register">
    <div class="auth-card-heading">
        <span class="auth-card-icon">✦</span>
        <span class="auth-eyebrow">JOIN GAMEIDSHOP</span>
        <h1>สร้างบัญชีใหม่</h1>
        <p>สมัครสมาชิกเพื่อสั่งซื้อและติดตามสถานะบัญชีเกมของคุณ</p>
    </div>
    <?php if (isset($error)): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="/register" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
        <label for="username">ชื่อผู้ใช้ (a-z, 0-9, _)</label>
        <input id="username" name="username" minlength="3" maxlength="50" value="<?= e($username ?? '') ?>" autocomplete="username" placeholder="ตั้งชื่อผู้ใช้" required>
        <label for="password">รหัสผ่าน (อย่างน้อย 8 ตัวอักษร)</label>
        <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="ตั้งรหัสผ่าน" required>
        <label for="password_confirmation">ยืนยันรหัสผ่าน</label>
        <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" placeholder="กรอกรหัสผ่านอีกครั้ง" required>
        <button type="submit">สมัครสมาชิก <span aria-hidden="true">→</span></button>
    </form>
    <p class="auth-switch">มีบัญชีอยู่แล้ว? <a href="/login">เข้าสู่ระบบ</a></p>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
