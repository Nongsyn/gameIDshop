<?php

class UserController extends Controller
{
    public function index(): void
    {
        Security::requireRole('admin');
        $this->view('admin/users', [
            'title' => 'จัดการผู้ใช้',
            'users' => (new User())->all(),
        ]);
    }
}