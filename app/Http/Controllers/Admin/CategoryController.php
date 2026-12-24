<?php

class CategoryController extends Controller
{
    public function index(): void
    {
        Security::requireRole('admin');
        $this->view('admin/categories/index', [
            'title' => 'จัดการหมวดหมู่',
            'categories' => (new Category())->all(),
        ]);
    }

    public function create(): void
    {
        Security::requireRole('admin');
        Security::verifyCsrf();
        $name = trim(postString('name'));
        if ($name === '' || strlen($name) > 100) {
            http_response_code(422);
            Security::setFlash('กรุณากรอกชื่อหมวดหมู่ไม่เกิน 100 ตัวอักษร');
            $this->redirect('/admin/categories');
        }

        try {
            (new Category())->create($name);
            Security::setFlash('เพิ่มหมวดหมู่แล้ว');
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }
            Security::setFlash('มีหมวดหมู่นี้อยู่แล้ว');
        }
        $this->redirect('/admin/categories');
    }

    public function delete(): void
    {
        Security::requireRole('admin');
        Security::verifyCsrf();
        (new Category())->delete(postInt('id'));
        Security::setFlash('ลบหมวดหมู่แล้ว');
        $this->redirect('/admin/categories');
    }
}