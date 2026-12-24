<?php

class Router
{
    private array $routes = [];

    public function get(string $uri, callable $callback): void
    {
        $this->routes['GET'][$uri] = $callback;
    }

    public function post(string $uri, callable $callback): void
    {
        $this->routes['POST'][$uri] = $callback;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $uri = rtrim($uri, '/');

        if ($uri === '') {
            $uri = '/';
        }

        if (isset($this->routes[$method][$uri])) {
            call_user_func($this->routes[$method][$uri]);
            return;
        }

        foreach ($this->routes as $routes) {
            if (isset($routes[$uri])) {
                http_response_code(405);
                header('Allow: ' . implode(', ', array_keys(array_filter(
                    $this->routes,
                    static fn (array $registered): bool => isset($registered[$uri])
                ))));
                echo '405 - Method Not Allowed';
                return;
            }
        }

        http_response_code(404);
        echo '404 - Page Not Found';
    }
}
