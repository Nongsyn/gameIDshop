<?php

class HomeController extends Controller
{
    public function index(): void
    {
        $data = [
            'title' => 'GameIDShop',
            'description' => 'ร้านค้าไอดีเกมออนไลน์',
            'products' => (new Product())->available(),
        ];

        $this->view('home/index', $data);
    }
}