<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="profile-page">
    <div class="profile-heading">
        <span class="profile-eyebrow">บัญชีของฉัน</span>
        <h1>โปรไฟล์</h1>
        <p>ข้อมูลบัญชีผู้ใช้ของคุณ</p>
    </div>

    <section class="profile-summary">
        <div class="profile-identity">
            <span class="profile-avatar"><?= e(strtoupper(substr($profile['username'], 0, 1))) ?></span>
            <div>
                <span class="profile-label">สมาชิก GameIDShop</span>
                <h2><?= e($profile['username']) ?></h2>
                <span class="profile-role"><span></span> ลูกค้า</span>
            </div>
        </div>
        <a class="button" href="/orders">ดูคำสั่งซื้อของฉัน <span aria-hidden="true">→</span></a>
    </section>

    <div class="profile-content-grid">
        <section class="panel profile-details">
            <div class="profile-section-heading">
                <span class="profile-section-icon">◎</span>
                <div>
                    <h2>ข้อมูลบัญชี</h2>
                    <p>รายละเอียดพื้นฐานของบัญชีที่ลงทะเบียนไว้</p>
                </div>
            </div>
            <dl class="profile-info-list">
                <div>
                    <dt>ชื่อผู้ใช้</dt>
                    <dd><?= e($profile['username']) ?></dd>
                </div>
                <div>
                    <dt>รหัสสมาชิก</dt>
                    <dd>#<?= e($profile['id']) ?></dd>
                </div>
                <div>
                    <dt>ประเภทบัญชี</dt>
                    <dd>ลูกค้า</dd>
                </div>
                <div>
                    <dt>สมัครสมาชิกเมื่อ</dt>
                    <dd><?= e($profile['created_at']) ?></dd>
                </div>
            </dl>
        </section>

        <aside class="panel profile-help">
            <span class="profile-help-icon">i</span>
            <h2>จัดการบัญชีของคุณ</h2>
            <p>ตรวจสอบสถานะคำสั่งซื้อและข้อมูลการส่งมอบได้จากหน้าคำสั่งซื้อของฉัน</p>
            <a href="/orders">ไปที่คำสั่งซื้อ <span aria-hidden="true">→</span></a>
        </aside>
    </div>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
