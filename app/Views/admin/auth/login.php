<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'เข้าสู่ระบบผู้ดูแล') ?> | GameIDShop</title>
    <link rel="stylesheet" href="/css/app.css?v=2026122402">
</head>
<body class="admin-login-page">
<main class="admin-login-shell">
    <section class="admin-login-intro">
        <a class="admin-login-brand" href="/">
            <span class="admin-login-mark">G</span>
            <span>GAMEIDSHOP</span>
        </a>
        <div class="admin-login-message">
            <span class="admin-login-kicker">ADMIN CONTROL CENTER</span>
            <h1>จัดการร้านของคุณ<br>ได้ในที่เดียว</h1>
            <p>ดูแลสินค้า คำสั่งซื้อ และลูกค้าของร้าน GameIDShop ผ่านระบบหลังบ้าน</p>
        </div>
        <span class="admin-login-footnote">พื้นที่สำหรับผู้ดูแลระบบเท่านั้น</span>
    </section>
    <section class="admin-login-form-side">
        <div class="admin-login-card">
            <span class="admin-login-card-icon">⌑</span>
            <span class="admin-login-kicker">ยินดีต้อนรับกลับ</span>
            <h2>เข้าสู่ระบบผู้ดูแล</h2>
            <p class="admin-login-subtitle">กรอกข้อมูลบัญชีผู้ดูแลเพื่อดำเนินการต่อ</p>
            <?php if (isset($error)): ?>
                <p class="error admin-login-error" role="alert"><?= e($error) ?></p>
            <?php endif; ?>
            <form method="post" action="/admin/login" class="admin-login-form">
                <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                <label for="username">ชื่อผู้ใช้</label>
                <input id="username" name="username" autocomplete="username" placeholder="กรอกชื่อผู้ใช้" required autofocus>
                <label for="password">รหัสผ่าน</label>
                <input id="password" type="password" name="password" autocomplete="current-password" placeholder="กรอกรหัสผ่าน" required>
                <button type="submit">เข้าสู่ระบบ <span aria-hidden="true">→</span></button>
            </form>
            <a class="admin-login-back" href="/">← กลับไปยังหน้าร้าน</a>
        </div>
    </section>
</main>
</body>
</html>
