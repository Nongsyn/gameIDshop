<?php

class AdminOrderController extends Controller
{
    public function index(): void
    {
        Security::requireRole('admin');
        $this->view('admin/orders', [
            'title' => 'จัดการคำสั่งซื้อ',
            'orders' => (new Order())->all(),
        ]);
    }

    public function update(): void
    {
        Security::requireRole('admin');
        Security::verifyCsrf();
        $status = postString('status');
        if (!in_array($status, ['paid', 'completed', 'cancelled'], true)) {
            http_response_code(422);
            exit('สถานะคำสั่งซื้อไม่ถูกต้อง');
        }

        if (!(new Order())->updateStatus(postInt('id'), $status)) {
            Security::setFlash('ไม่สามารถเปลี่ยนสถานะคำสั่งซื้อนี้ได้');
        } else {
            Security::setFlash('อัปเดตสถานะคำสั่งซื้อแล้ว');
        }
        $this->redirect('/admin/orders');
    }
}