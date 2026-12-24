<?php

class PaymentController extends Controller
{
    public function index(): void
    {
        Security::requireRole('admin');
        $this->view('admin/payments', [
            'title' => 'ตรวจสอบการชำระเงิน',
            'orders' => (new Order())->all(),
        ]);
    }
}