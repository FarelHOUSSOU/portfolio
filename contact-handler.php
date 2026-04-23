<?php

declare(strict_types=1);

// Seules les requêtes POST sont acceptées
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

define('ROOT', __DIR__);
require ROOT . '/vendor/autoload.php';
require ROOT . '/config/config.php';

spl_autoload_register(function (string $class): void {
    $map = [
        'Core\\'     => ROOT . '/admin/app/core/',
        'Models\\'   => ROOT . '/admin/app/models/',
        'Services\\' => ROOT . '/admin/app/services/',
    ];
    foreach ($map as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = $dir . substr($class, strlen($prefix)) . '.php';
            if (file_exists($file)) { require $file; }
        }
    }
});

// ─── Helpers ──────────────────────────────────────────────────────────────────

function respond(bool $success, string $message = '', array $extra = []): never
{
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
    exit;
}

// ─── Honeypot anti-spam ───────────────────────────────────────────────────────
// Le champ "website" est invisible pour les humains, les bots le remplissent.
if (!empty($_POST['website'])) {
    respond(true); // Fausse réussite pour ne pas alerter le bot
}

// ─── Collecte et nettoyage des inputs ─────────────────────────────────────────

$prenom      = trim($_POST['prenom']      ?? '');
$nom         = trim($_POST['nom']         ?? '');
$email       = trim($_POST['email']       ?? '');
$type_projet = trim($_POST['type_projet'] ?? '');
$budget      = trim($_POST['budget']      ?? '');
$message     = trim($_POST['message']     ?? '');

// ─── Validation serveur ───────────────────────────────────────────────────────

$errors = [];

if (mb_strlen($prenom) < 2) {
    $errors['prenom'] = 'Le prénom doit contenir au moins 2 caractères.';
}
if (mb_strlen($nom) < 2) {
    $errors['nom'] = 'Le nom doit contenir au moins 2 caractères.';
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Adresse email invalide.';
}

$typesAutorises = ['site_web', 'app_web', 'saas', 'ia', 'wordpress', 'maintenance', 'autre'];
if (!in_array($type_projet, $typesAutorises, true)) {
    $errors['type_projet'] = 'Veuillez sélectionner un type de projet valide.';
}
if (mb_strlen($message) < 10) {
    $errors['message'] = 'Le message doit contenir au moins 10 caractères.';
}

// Longueurs max (protection contre les abus)
if (mb_strlen($prenom) > 100)      $errors['prenom']  = 'Prénom trop long.';
if (mb_strlen($nom) > 100)         $errors['nom']     = 'Nom trop long.';
if (mb_strlen($message) > 5000)    $errors['message'] = 'Message trop long (5000 caractères max).';

if (!empty($errors)) {
    http_response_code(422);
    respond(false, 'Veuillez corriger les erreurs du formulaire.', ['errors' => $errors]);
}

// ─── Insertion en base ────────────────────────────────────────────────────────

try {
    $ip = filter_var(
        $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '',
        FILTER_VALIDATE_IP
    ) ?: '';

    $contactData = [
        'prenom'      => $prenom,
        'nom'         => $nom,
        'email'       => $email,
        'type_projet' => $type_projet,
        'budget'      => $budget,
        'message'     => $message,
        'ip'          => $ip,
    ];

    $contactModel = new Models\Contact();
    $contactModel->create($contactData);

    // Notification email à l'admin — échec silencieux pour ne pas bloquer l'UX
    try {
        $mail = new Services\MailService();
        $mail->sendAdminNotification($contactData);
    } catch (\Exception $e) {
        error_log('[contact-handler] Notification admin échouée : ' . $e->getMessage());
    }

    respond(true, 'Message envoyé avec succès.');

} catch (\Exception $e) {
    error_log('[contact-handler] Erreur BDD : ' . $e->getMessage());
    http_response_code(500);
    respond(false, 'Une erreur est survenue. Veuillez réessayer ou me contacter directement par email.');
}
