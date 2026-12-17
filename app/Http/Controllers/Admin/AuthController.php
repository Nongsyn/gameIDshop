<?php

class AuthController extends Controller
{
    public function login(): void
    {
        $this->view('admin/auth/login', [
            'title' => 'Admin Login | GameIDShop'
        ]);
    }
}
