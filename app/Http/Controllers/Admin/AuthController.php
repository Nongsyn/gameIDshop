<?php

class AdminAuthController extends Controller
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $username = trim(postString('username'));
            $password = postString('password');

            // ค้นหาบัญชีผู้ดูแลจากตาราง users ที่ใช้จริง
            $stmt = Database::connect()->prepare(
                "SELECT id, username, password_hash, role
                 FROM users
                 WHERE username = :username
                 LIMIT 1"
            );

            $stmt->execute([
                'username' => $username
            ]);

            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            // ตรวจสอบบัญชีและรหัสผ่าน
            if (
                $admin !== false &&
                in_array($admin['role'], ['admin', 'super_admin'], true) &&
                password_verify($password, $admin['password_hash'])
            ) {
                Security::login([
                    'id' => $admin['id'],
                    'username' => $admin['username'],
                    'role' => $admin['role']
                ]);

                $this->redirect('/admin');
                return;
            }

            http_response_code(401);

            $this->view('admin/auth/login', [
                'title' => 'เข้าสู่ระบบผู้ดูแล',
                'error' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง'
            ]);

            return;
        }

        $this->view('admin/auth/login', [
            'title' => 'เข้าสู่ระบบผู้ดูแล'
        ]);
    }
}