<?php

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            http_response_code(500);
            exit('View not found: ' . htmlspecialchars($view));
        }

        $data['currentUser'] = Security::user();
        $data['flash'] = Security::takeFlash();
        extract($data, EXTR_SKIP);

        require $viewPath;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}
