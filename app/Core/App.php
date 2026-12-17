<?php

require_once __DIR__ . '/Router.php';
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/Model.php';

require_once __DIR__ . '/../Http/Controllers/HomeController.php';
require_once __DIR__ . '/../Http/Controllers/Admin/AuthController.php';

class App
{
    public function run(): void
    {
        $router = new Router();

        $router->get('/', function () {
            $controller = new HomeController();
            $controller->index();
        });

        $router->get('/admin/login', function () {
            $controller = new AuthController();
            $controller->login();
        });

        $router->get('/products', function () {
            echo "Products Page";
        });

        $router->get('/login', function () {
            echo "Login Page";
        });

        $router->get('/register', function () {
            echo "Register Page";
        });

        $router->dispatch();


    $router->get('/admin/test-db', function () {
    try {
        $db = Database::connect();
        $db->query('SELECT 1');

        echo '<h2 style="color:green;">Database Connected Successfully!</h2>';
        echo '<p>เชื่อมต่อฐานข้อมูล GameIDShop สำเร็จ</p>';

    } catch (Throwable $e) {
        http_response_code(500);

        echo '<h2 style="color:red;">Database Connection Failed</h2>';
        echo '<p>ไม่สามารถเชื่อมต่อฐานข้อมูลได้</p>';

        error_log($e->getMessage());
    }
});

    }
    
}
