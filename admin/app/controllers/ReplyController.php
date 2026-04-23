<?php

namespace Controllers;

use Models\Contact;
use Models\ReponseContact;
use Services\MailService;
use PHPMailer\PHPMailer\Exception as MailException;

class ReplyController extends \Core\Controller
{
    private Contact        $contactModel;
    private ReponseContact $reponseModel;

    public function __construct()
    {
        $this->contactModel = new Contact();
        $this->reponseModel = new ReponseContact();
    }

    // ─── Formulaire de réponse ────────────────────────────────────────────────

    public function form(): void
    {
        $this->requireAuth();

        $id = (int) $this->param('id');
        if ($id <= 0) {
            $this->redirect('messages');
        }

        $message = $this->contactModel->getById($id);
        if (!$message) {
            $this->flash('error', 'Message introuvable.');
            $this->redirect('messages');
        }

        $typeLabels = [
            'site_web'    => 'Site web professionnel',
            'app_web'     => 'Application web',
            'saas'        => 'Solution SaaS',
            'ia'          => 'Intégration IA',
            'wordpress'   => 'Site WordPress',
            'maintenance' => 'Maintenance / Support',
            'autre'       => 'Autre',
        ];
        $typeLabel = $typeLabels[$message['type_projet']] ?? $message['type_projet'];

        $stats = $this->contactModel->getStats();

        $this->render('reply/form', [
            'pageTitle'  => 'Répondre — ' . $message['prenom'] . ' ' . $message['nom'],
            'message'    => $message,
            'typeLabel'  => $typeLabel,
            'stats'      => $stats,
            'csrf'       => $this->generateCsrfToken(),
            'flash'      => $this->getFlash(),
            'sujetDefaut' => 'Re : votre demande — ' . $typeLabel,
        ]);
    }

    // ─── Envoi de la réponse ──────────────────────────────────────────────────

    public function send(): void
    {
        $this->requireAuth();

        if (!$this->verifyCsrfToken()) {
            $this->flash('error', 'Requête invalide. Veuillez réessayer.');
            $this->redirect('messages');
        }

        $contactId = (int) ($_POST['contact_id'] ?? 0);
        $sujet     = $this->input('sujet');
        $contenu   = $this->input('contenu');

        if ($contactId <= 0) {
            $this->redirect('messages');
        }

        $message = $this->contactModel->getById($contactId);
        if (!$message) {
            $this->flash('error', 'Message introuvable.');
            $this->redirect('messages');
        }

        // ─── Validation ───────────────────────────────────────────────────────
        $errors = [];
        if (empty($sujet)) {
            $errors[] = 'Le sujet est requis.';
        } elseif (mb_strlen($sujet) > 255) {
            $errors[] = 'Le sujet est trop long (255 caractères max).';
        }
        if (mb_strlen($contenu) < 10) {
            $errors[] = 'La réponse doit contenir au moins 10 caractères.';
        }

        if (!empty($errors)) {
            $this->flash('error', implode(' ', $errors));
            $this->redirect('reply', ['id' => $contactId]);
        }

        // ─── Envoi email ──────────────────────────────────────────────────────
        try {
            $mail = new MailService();
            $mail->sendReply(
                $message['email'],
                $message['prenom'] . ' ' . $message['nom'],
                $sujet,
                $contenu
            );
        } catch (MailException $e) {
            error_log('[ReplyController] Envoi email échoué : ' . $e->getMessage());
            $this->flash('error', 'Erreur lors de l\'envoi : ' . $e->getMessage());
            $this->redirect('reply', ['id' => $contactId]);
        }

        // ─── Enregistrement en base ───────────────────────────────────────────
        $this->reponseModel->create([
            'contact_id' => $contactId,
            'sujet'      => $sujet,
            'contenu'    => $contenu,
        ]);

        // ─── Mise à jour du statut ────────────────────────────────────────────
        $this->contactModel->updateStatut($contactId, 'repondu');

        $this->flash('success', 'Réponse envoyée avec succès à ' . $message['email'] . '.');
        $this->redirect('messages', ['action' => 'show', 'id' => $contactId]);
    }
}
