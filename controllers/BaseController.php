<?php

// Classe de base Controller
class Controller
{
    protected function view(string $path, array $data = []): void
    {
        extract($data);

        $viewPath = __DIR__ . "/../views/{$path}.php";
        if (!file_exists($viewPath)) {
            throw new RuntimeException("View {$path} not found.");
        }

        require $viewPath;
    }

    protected function redirect(string $path): void
    {
        if (function_exists('url')) {
            $url = url($path);
        } else {
            $basePath = dirname($_SERVER['SCRIPT_NAME'] ?? '/prjt');
            if ($basePath === '/' || $basePath === '.') {
                $basePath = '/prjt';
            }
            $url = $basePath . '/' . ltrim($path, '/');
        }
        
        header("Location: {$url}");
        exit;
    }
}

