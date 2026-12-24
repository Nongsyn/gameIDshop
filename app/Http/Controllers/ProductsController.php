<?php

class ProductsController extends Controller
{
    public function index(): void
    {
        $this->view('products/index', [
            'title' => 'รายการไอดีเกม',
            'products' => (new Product())->available(),
        ]);
    }
}
