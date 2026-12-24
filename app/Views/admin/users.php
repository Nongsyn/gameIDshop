<?php require __DIR__ . '/../layout/header.php'; ?>
<h1>ผู้ใช้</h1>
<div class="table-wrap"><table>
    <thead><tr><th>ชื่อผู้ใช้</th><th>สิทธิ์</th><th>สมัครเมื่อ</th></tr></thead>
    <tbody><?php foreach ($users as $user): ?>
        <tr><td><?= e($user['username']) ?></td><td><?= e($user['role']) ?></td><td><?= e($user['created_at']) ?></td></tr>
    <?php endforeach; ?></tbody>
</table></div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
