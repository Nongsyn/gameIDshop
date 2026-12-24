<?php

class CustomerOrderController extends Controller
{
    public function index(): void
    {
        $user = Security::requireRole('customer');
        $this->view('order/index', [
            'title' => 'คำสั่งซื้อของฉัน',
            'orders' => (new Order())->forUser($user['id']),
        ]);
    }

    public function create(): void
    {
        $user = Security::requireRole('customer');
        Security::verifyCsrf();
        $orderId = (new Order())->create($user['id'], postInt('product_id'));

        if ($orderId === 0) {
            Security::setFlash('สินค้านี้ถูกจองหรือขายไปแล้ว');
        } else {
            Security::setFlash('สร้างคำสั่งซื้อ #' . $orderId . ' แล้ว กรุณารอแอดมินตรวจสอบการชำระเงิน');
        }
        $this->redirect('/orders');
    }
}
