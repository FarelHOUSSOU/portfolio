<?php

declare(strict_types=1);

// ─── Racine du projet ─────────────────────────────────────────────────────────
define('ROOT', dirname(__DIR__));

// ─── Autoloader Composer (PHPMailer + autres) ─────────────────────────────────
require ROOT . '/vendor/autoload.php';

// ─── Configuration globale ────────────────────────────────────────────────────
require ROOT . '/config/config.php';

// ─── Autoloader PSR-4 maison (Core, Controllers, Models) ─────────────────────
spl_autoload_register(function (string $class): void {
    $namespaces = [
        'Core\\'        => ROOT . '/admin/app/core/',
        'Controllers\\' => ROOT . '/admin/app/controllers/',
        'Models\\'      => ROOT . '/admin/app/models/',
        'Services\\'    => ROOT . '/admin/app/services/',
    ];

    foreach ($namespaces as $prefix => $baseDir) {
        if (str_starts_with($class, $prefix)) {
            $relative = substr($class, strlen($prefix));
            $file     = $baseDir . str_replace('\\', '/', $relative) . '.php';
            if (file_exists($file)) {
                require $file;
                return;
            }
        }
    }
});

// ─── Session sécurisée ────────────────────────────────────────────────────────
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Strict');
session_name(SESSION_NAME);
session_start();

// ─── Expiration de session par inactivité ─────────────────────────────────────
if (!empty($_SESSION['admin_id'])) {
    $idle = time() - ($_SESSION['last_activity'] ?? 0);
    if ($idle > SESSION_EXPIRY) {
        session_unset();
        session_destroy();
        header('Location: ' . ADMIN_URL . '/index.php');
        exit;
    }
    $_SESSION['last_activity'] = time();
}

// ─── Lancement du routeur ─────────────────────────────────────────────────────
(new Core\App())->run();
