<?php

class DashboardController extends Controller
{
    public function index(): void
    {
        Security::requireRole('admin');
        $db = Database::connect();
        $stats = [
            'products' => (int) $db->query("SELECT COUNT(*) FROM products WHERE status = 'available'")->fetchColumn(),
            'orders' => (int) $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending_payment'")->fetchColumn(),
            'users' => (int) $db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn(),
            'sales' => (float) $db->query("SELECT COALESCE(SUM(amount), 0) FROM orders WHERE status IN ('paid', 'completed')")->fetchColumn(),
        ];
        $this->view('admin/dashboard', ['title' => 'หลังบ้าน', 'stats' => $stats]);
    }
}