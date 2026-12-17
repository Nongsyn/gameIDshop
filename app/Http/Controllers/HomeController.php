<?php

class HomeController extends Controller
{
    public function index(): void
    {
        $data = [
            'title' => 'GameIDShop',
            'description' => 'ร้านค้าไอดีเกมออนไลน์'
        ];

        $this->view('home/index', $data);
    }
}