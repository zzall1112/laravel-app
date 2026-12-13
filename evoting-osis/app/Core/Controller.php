<?php
declare(strict_types=1);

class Controller
{
    protected function view(string $path, array $data = []): void
    {
        $file = __DIR__ . '/../Views/' . $path . '.php';
        if (!is_file($file)) {
            http_response_code(404);
            echo 'Halaman tidak ditemukan.';
            return;
        }
        extract($data, EXTR_SKIP);
        require $file;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}
