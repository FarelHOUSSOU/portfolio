<?php

namespace Controllers;

use Models\Admin;

class AuthController extends \Core\Controller
{
    private Admin $adminModel;

    public function __construct()
    {
        $this->adminModel = new Admin();
    }

    // ─── Affichage du formulaire de login ─────────────────────────────────────

    public function loginForm(): void
    {
        if (!empty($_SESSION['admin_id'])) {
            $this->redirect('dashboard');
        }

        $this->render('auth/login', [
            'csrf'  => $this->generateCsrfToken(),
            'flash' => $this->getFlash(),
        ], 'auth');
    }

    // ─── Traitement du login ──────────────────────────────────────────────────

    public function login(): void
    {
        if (!$this->isPost()) {
            $this->redirect();
        }

        if (!$this->verifyCsrfToken()) {
            $this->flash('error', 'Requête invalide. Veuillez réessayer.');
            $this->redirect('login');
        }

        $email    = $this->input('email');
        $password = $this->input('password');

        if (empty($email) || empty($password)) {
            $this->flash('error', 'Veuillez renseigner votre email et votre mot de passe.');
            $this->redirect('login');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Format d\'email invalide.');
            $this->redirect('login');
        }

        $admin = $this->adminModel->authenticate($email, $password);

        if (!$admin) {
            sleep(1); // Ralentissement anti brute-force
            $this->flash('error', 'Email ou mot de passe incorrect.');
            $this->redirect('login');
        }

        // Régénérer l'ID de session pour prévenir la fixation de session
        session_regenerate_id(true);

        $_SESSION['admin_id']      = $admin['id'];
        $_SESSION['admin_nom']     = $admin['nom'];
        $_SESSION['admin_email']   = $admin['email'];
        $_SESSION['last_activity'] = time();

        $this->redirect('dashboard');
    }

    // ─── Déconnexion ──────────────────────────────────────────────────────────

    public function logout(): void
    {
        $this->requireAuth();

        session_unset();
        session_destroy();

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                SESSION_NAME, '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }

        header('Location: ' . ADMIN_URL . '/index.php');
        exit;
    }
}
