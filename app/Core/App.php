<?php

require_once __DIR__ . '/Router.php';
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/Security.php';
require_once __DIR__ . '/DeliveryCipher.php';
require_once __DIR__ . '/helpers.php';

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/../Http/Controllers/HomeController.php';
require_once __DIR__ . '/../Http/Controllers/AuthController.php';
require_once __DIR__ . '/../Http/Controllers/ProfileController.php';
require_once __DIR__ . '/../Http/Controllers/OrderController.php';
require_once __DIR__ . '/../Http/Controllers/ProductsController.php';
require_once __DIR__ . '/../Http/Controllers/Admin/AuthController.php';
require_once __DIR__ . '/../Http/Controllers/Admin/DashboardController.php';
require_once __DIR__ . '/../Http/Controllers/Admin/CategoryController.php';
require_once __DIR__ . '/../Http/Controllers/Admin/ProductController.php';
require_once __DIR__ . '/../Http/Controllers/Admin/OrderController.php';
require_once __DIR__ . '/../Http/Controllers/Admin/PaymentController.php';
require_once __DIR__ . '/../Http/Controllers/Admin/UserController.php';

class App
{
    public function run(): void
    {
        $router = new Router();

        $router->get('/', function () {
            $controller = new HomeController();
            $controller->index();
        });
        $router->get('/products', [new ProductsController(), 'index']);
        $router->get('/login', [new AuthController(), 'login']);
        $router->post('/login', [new AuthController(), 'login']);
        $router->get('/register', [new AuthController(), 'register']);
        $router->post('/register', [new AuthController(), 'register']);
        $router->post('/logout', [new AuthController(), 'logout']);
        $router->get('/profile', [new ProfileController(), 'index']);
        $router->get('/orders', [new CustomerOrderController(), 'index']);
        $router->post('/orders', [new CustomerOrderController(), 'create']);

        $router->get('/admin/login', function () {
            $controller = new AdminAuthController();
            $controller->login();
        });
        $router->post('/admin/login', [new AdminAuthController(), 'login']);
        $router->get('/admin', [new DashboardController(), 'index']);
        $router->get('/admin/categories', [new CategoryController(), 'index']);
        $router->post('/admin/categories', [new CategoryController(), 'create']);
        $router->post('/admin/categories/delete', [new CategoryController(), 'delete']);
        $router->get('/admin/products', [new ProductController(), 'index']);
        $router->post('/admin/products', [new ProductController(), 'save']);
        $router->post('/admin/products/delete', [new ProductController(), 'delete']);
        $router->get('/admin/orders', [new AdminOrderController(), 'index']);
        $router->post('/admin/orders/status', [new AdminOrderController(), 'update']);
        $router->get('/admin/payments', [new PaymentController(), 'index']);
        $router->get('/admin/users', [new UserController(), 'index']);

        $router->get('/admin/test-db', function () {
            try {
                $db = Database::connect();
                $db->query('SELECT 1');
                echo 'Database Connected Successfully!';
            } catch (Throwable $e) {
                http_response_code(500);
                echo 'Database Connection Failed';
                error_log($e->getMessage());
            }
        });

        $router->dispatch();
    }
}
