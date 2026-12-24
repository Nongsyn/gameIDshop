<?php

class AuthController extends Controller
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();
            $username = trim(postString('username'));
            $password = postString('password');
            $user = (new User())->findByUsername($username);

            if ($user !== null && password_verify($password, $user['password_hash'])) {
                Security::login($user);
                $this->redirect($user['role'] === 'admin' ? '/admin' : '/');
            }

            http_response_code(401);
            $this->view('auth/login', [
                'title' => 'เข้าสู่ระบบ',
                'error' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง',
            ]);
            return;
        }

        $this->view('auth/login', ['title' => 'เข้าสู่ระบบ']);
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();
            $username = trim(postString('username'));
            $password = postString('password');
            $confirmPassword = postString('password_confirmation');
            $error = null;

            if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
                $error = 'ชื่อผู้ใช้ต้องมี 3-50 ตัวอักษร และใช้ได้เฉพาะ a-z, 0-9 หรือ _';
            } elseif (strlen($password) < 8) {
                $error = 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
            } elseif ($password !== $confirmPassword) {
                $error = 'รหัสผ่านยืนยันไม่ตรงกัน';
            }

            if ($error === null) {
                try {
                    $userId = (new User())->create($username, $password);
                    Security::login([
                        'id' => $userId,
                        'username' => $username,
                        'role' => 'customer',
                    ]);
                    $this->redirect('/');
                } catch (PDOException $exception) {
                    if ($exception->getCode() !== '23000') {
                        throw $exception;
                    }
                    $error = 'ชื่อผู้ใช้นี้ถูกใช้งานแล้ว';
                }
            }

            http_response_code(422);
            $this->view('auth/register', [
                'title' => 'สมัครสมาชิก',
                'error' => $error,
                'username' => $username,
            ]);
            return;
        }

        $this->view('auth/register', ['title' => 'สมัครสมาชิก']);
    }

    public function logout(): void
    {
        Security::verifyCsrf();
        Security::logout();
        $this->redirect('/login');
    }
}
