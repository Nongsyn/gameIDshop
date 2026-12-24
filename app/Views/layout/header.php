<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'GameIDShop') ?></title>
    <link rel="stylesheet" href="/css/app.css?v=2026122412">
</head>
<body class="<?= $currentUser !== null && in_array($currentUser['role'], ['admin', 'super_admin'], true) ? 'admin-body' : '' ?>">
<?php if ($currentUser !== null && in_array($currentUser['role'], ['admin', 'super_admin'], true)): ?>
    <aside class="admin-sidebar">
        <a class="admin-brand" href="/admin">
            <span class="admin-brand-mark">G</span>
            <span><strong>GAMEIDSHOP</strong><small>ผู้ดูแลระบบ</small></span>
        </a>
        <nav class="admin-nav">
            <a href="/admin" class="<?= parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) === '/admin' ? 'active' : '' ?>">
                <span>▦</span> ภาพรวม
            </a>
            <a href="/admin/categories" class="<?= str_starts_with(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/admin/categories') ? 'active' : '' ?>">
                <span>◫</span> หมวดหมู่
            </a>
            <a href="/admin/products" class="<?= str_starts_with(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/admin/products') ? 'active' : '' ?>">
                <span>▣</span> สินค้า
            </a>
            <a href="/admin/orders" class="<?= str_starts_with(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/admin/orders') ? 'active' : '' ?>">
                <span>≡</span> คำสั่งซื้อ
            </a>
            <a href="/admin/payments" class="<?= str_starts_with(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/admin/payments') ? 'active' : '' ?>">
                <span>฿</span> การชำระเงิน
            </a>
            <a href="/admin/users" class="<?= str_starts_with(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/admin/users') ? 'active' : '' ?>">
                <span>◎</span> ผู้ใช้งาน
            </a>
        </nav>
        <div class="admin-user">
            <span class="admin-avatar"><?= e(strtoupper(substr($currentUser['username'], 0, 1))) ?></span>
            <div><strong><?= e($currentUser['username']) ?></strong><small>ผู้ดูแลระบบ</small></div>
            <form method="post" action="/logout" class="inline-form">
                <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                <button class="admin-logout" type="submit" title="ออกจากระบบ">⏻</button>
            </form>
        </div>
    </aside>
<?php else: ?>
    <header class="site-header">
        <a class="brand" href="/">GAMEIDSHOP</a>
        <nav>
            <?php if (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) !== '/'): ?>
                <a class="home-nav-button" href="/">← หน้าหลัก</a>
            <?php endif; ?>
            <a href="/products">สินค้า</a>
            <?php if ($currentUser === null): ?>
                <a href="/login">เข้าสู่ระบบ</a>
                <a href="/register">สมัครสมาชิก</a>
            <?php else: ?>
                <?php if ($currentUser['role'] === 'customer'): ?>
                    <a href="/profile">โปรไฟล์</a>
                <?php endif; ?>
                <a href="/orders">คำสั่งซื้อของฉัน</a>
                <form method="post" action="/logout" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= e(Security::csrfToken()) ?>">
                    <button class="link-button" type="submit">ออกจากระบบ (<?= e($currentUser['username']) ?>)</button>
                </form>
            <?php endif; ?>
        </nav>
    </header>
<?php endif; ?>
<main class="<?= $currentUser !== null && in_array($currentUser['role'], ['admin', 'super_admin'], true) ? 'admin-main' : 'container' ?>">
    <?php if ($currentUser !== null && in_array($currentUser['role'], ['admin', 'super_admin'], true)): ?>
        <header class="admin-topbar">
            <div>
                <span class="admin-eyebrow">GAMEIDSHOP ADMIN</span>
                <h1><?= e($title ?? 'หลังบ้าน') ?></h1>
            </div>
            <a class="button admin-store-link" href="/" target="_blank">ดูหน้าร้าน <span>↗</span></a>
        </header>
    <?php endif; ?>
    <?php if ($flash !== null): ?>
        <div class="notice"><?= e($flash) ?></div>
    <?php endif; ?>
