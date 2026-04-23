<?php

namespace Core;

abstract class Controller
{
    // ─── Rendu ───────────────────────────────────────────────────────────────

    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);

        ob_start();
        $viewFile = ROOT . '/admin/app/views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            throw new \RuntimeException("Vue introuvable : {$view}");
        }
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = ROOT . '/admin/app/views/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            throw new \RuntimeException("Layout introuvable : {$layout}");
        }
        require $layoutFile;
    }

    // ─── Redirection ─────────────────────────────────────────────────────────

    protected function redirect(string $route = '', array $params = []): void
    {
        $url = ADMIN_URL . '/index.php';
        if ($route !== '') {
            $url .= '?route=' . $route;
            foreach ($params as $key => $value) {
                $url .= '&' . urlencode((string) $key) . '=' . urlencode((string) $value);
            }
        }
        header('Location: ' . $url);
        exit;
    }

    // ─── Sécurité ─────────────────────────────────────────────────────────────

    protected function requireAuth(): void
    {
        if (empty($_SESSION['admin_id'])) {
            $this->redirect();
        }
    }

    protected function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyCsrfToken(): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    protected function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function input(string $key, string $default = ''): string
    {
        return trim($_POST[$key] ?? $default);
    }

    protected function param(string $key, string $default = ''): string
    {
        return trim($_GET[$key] ?? $default);
    }

    // ─── Messages flash ───────────────────────────────────────────────────────

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function getFlash(): ?array
    {
        if (!empty($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
