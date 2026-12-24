<?php

class ProfileController extends Controller
{
    public function index(): void
    {
        $sessionUser = Security::requireRole('customer');
        $profile = (new User())->findProfileById($sessionUser['id']);

        if ($profile === null) {
            http_response_code(404);
            exit('ไม่พบบัญชีผู้ใช้');
        }

        $this->view('profile/index', [
            'title' => 'โปรไฟล์ของฉัน',
            'profile' => $profile,
        ]);
    }
}
