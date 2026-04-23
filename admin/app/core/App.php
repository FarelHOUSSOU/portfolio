<?php

namespace Core;

class App
{
    /**
     * Table de routage : "METHOD:route:action" => [Controller, méthode]
     * L'action est optionnelle — si absente, la clé se termine après la route.
     */
    private array $routes = [
        // Auth
        'GET:'              => ['AuthController', 'loginForm'],
        'GET:login'         => ['AuthController', 'loginForm'],
        'POST:login'        => ['AuthController', 'login'],
        'GET:logout'        => ['AuthController', 'logout'],

        // Dashboard
        'GET:dashboard'     => ['DashboardController', 'index'],

        // Messages
        'GET:messages'           => ['MessageController', 'index'],
        'GET:messages:show'      => ['MessageController', 'show'],
        'POST:messages:archive'  => ['MessageController', 'archive'],
        'POST:messages:delete'   => ['MessageController', 'delete'],

        // Réponses
        'GET:reply'         => ['ReplyController', 'form'],
        'POST:reply:send'   => ['ReplyController', 'send'],
    ];

    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $route  = trim($_GET['route'] ?? '');
        $action = trim($_GET['action'] ?? '');

        $key = $method . ':' . $route . ($action !== '' ? ':' . $action : '');

        if (!isset($this->routes[$key])) {
            $this->notFound();
            return;
        }

        [$controllerName, $methodName] = $this->routes[$key];
        $controllerClass = 'Controllers\\' . $controllerName;

        if (!class_exists($controllerClass)) {
            $this->notFound();
            return;
        }

        $controller = new $controllerClass();
        $controller->$methodName();
    }

    private function notFound(): void
    {
        http_response_code(404);
        require ROOT . '/admin/app/views/layouts/error.php';
    }
}
