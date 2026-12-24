<?php

class ProductController extends Controller
{
    public function index(): void
    {
        Security::requireRole('admin');
        $this->view('admin/products', [
            'title' => 'จัดการสินค้า',
            'products' => (new Product())->all(),
            'categories' => (new Category())->all(),
        ]);
    }

    public function save(): void
    {
        Security::requireRole('admin');
        Security::verifyCsrf();
        $id = postInt('id');
        $title = trim(postString('title'));
        $description = trim(postString('description'));
        $deliveryDetails = trim(postString('delivery_details'));
        $price = filter_var(postString('price'), FILTER_VALIDATE_FLOAT);
        $categoryId = postInt('category_id');

        if ($title === '' || strlen($title) > 160 || $price === false || $price < 0 || $price > 99999999.99 || $deliveryDetails === '') {
            http_response_code(422);
            Security::setFlash('กรุณากรอกข้อมูลสินค้าให้ครบและตรวจสอบราคา');
            $this->redirect('/admin/products');
        }

        (new Product())->save(
            $id > 0 ? $id : null,
            $categoryId > 0 ? $categoryId : null,
            $title,
            $description,
            (float) $price,
            $deliveryDetails
        );
        Security::setFlash('บันทึกสินค้าแล้ว');
        $this->redirect('/admin/products');
    }

    public function delete(): void
    {
        Security::requireRole('admin');
        Security::verifyCsrf();
        (new Product())->delete(postInt('id'));
        Security::setFlash('นำสินค้าออกจากหน้าร้านแล้ว');
        $this->redirect('/admin/products');
    }
}