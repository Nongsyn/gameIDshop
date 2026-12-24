<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="admin-resource-page">
    <div class="admin-resource-intro">
        <span class="admin-resource-eyebrow">CUSTOMER DIRECTORY</span>
        <p>รายชื่อบัญชีผู้ใช้ที่ลงทะเบียนใน GameIDShop</p>
    </div>

    <section class="panel admin-table-panel">
        <div class="admin-table-heading">
            <div><span class="admin-resource-eyebrow">REGISTERED ACCOUNTS</span><h2>ผู้ใช้งานทั้งหมด</h2></div>
            <span class="admin-table-count"><?= e(count($users)) ?> บัญชี</span>
        </div>
        <?php if ($users === []): ?>
            <div class="admin-table-empty"><span>◎</span><p>ยังไม่มีผู้ใช้งาน</p></div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="admin-data-table">
                    <thead><tr><th>ผู้ใช้งาน</th><th>สิทธิ์</th><th>วันที่สมัคร</th></tr></thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <span class="admin-user-cell">
                                        <span class="admin-user-cell-avatar"><?= e(strtoupper(substr($user['username'], 0, 1))) ?></span>
                                        <strong><?= e($user['username']) ?></strong>
                                    </span>
                                </td>
                                <td><span class="admin-role-badge"><?= e($user['role']) ?></span></td>
                                <td><?= e($user['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
