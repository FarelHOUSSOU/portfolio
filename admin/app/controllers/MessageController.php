<?php

namespace Controllers;

use Models\Contact;
use Models\ReponseContact;

class MessageController extends \Core\Controller
{
    private Contact        $contactModel;
    private ReponseContact $reponseModel;

    public function __construct()
    {
        $this->contactModel = new Contact();
        $this->reponseModel = new ReponseContact();
    }

    // ─── Liste des messages ───────────────────────────────────────────────────

    public function index(): void
    {
        $this->requireAuth();

        $search = $this->param('q');
        $statut = $this->param('statut');

        $statutsValides = ['nouveau', 'lu', 'repondu', 'archive'];

        if (!empty($search)) {
            $messages = $this->contactModel->search($search);
        } elseif (!empty($statut) && in_array($statut, $statutsValides, true)) {
            $messages = $this->contactModel->getByStatut($statut);
        } else {
            $messages = $this->contactModel->getAll();
            $statut   = '';
        }

        $stats = $this->contactModel->getStats();

        $this->render('messages/index', [
            'pageTitle' => 'Messages',
            'messages'  => $messages,
            'stats'     => $stats,
            'search'    => $search,
            'statut'    => $statut,
            'csrf'      => $this->generateCsrfToken(),
            'flash'     => $this->getFlash(),
        ]);
    }

    // ─── Détail d'un message ──────────────────────────────────────────────────

    public function show(): void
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

        // Passage automatique en "lu" si encore "nouveau"
        $this->contactModel->markAsRead($id);
        $message  = $this->contactModel->getById($id); // rafraîchi
        $reponses = $this->reponseModel->getByContactId($id);
        $stats    = $this->contactModel->getStats();

        $this->render('messages/show', [
            'pageTitle' => 'Message de ' . $message['prenom'] . ' ' . $message['nom'],
            'message'   => $message,
            'reponses'  => $reponses,
            'stats'     => $stats,
            'csrf'      => $this->generateCsrfToken(),
            'flash'     => $this->getFlash(),
        ]);
    }

    // ─── Archiver ─────────────────────────────────────────────────────────────

    public function archive(): void
    {
        $this->requireAuth();

        if (!$this->verifyCsrfToken()) {
            $this->flash('error', 'Action non autorisée.');
            $this->redirect('messages');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->contactModel->archive($id);
            $this->flash('success', 'Message archivé avec succès.');
        }

        // Retour à la page de détail si précisée, sinon liste
        $from = (int) ($_POST['from'] ?? 0);
        $from > 0
            ? $this->redirect('messages', ['action' => 'show', 'id' => $from])
            : $this->redirect('messages');
    }

    // ─── Supprimer ────────────────────────────────────────────────────────────

    public function delete(): void
    {
        $this->requireAuth();

        if (!$this->verifyCsrfToken()) {
            $this->flash('error', 'Action non autorisée.');
            $this->redirect('messages');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->contactModel->delete($id);
            $this->flash('success', 'Message supprimé définitivement.');
        }

        $this->redirect('messages');
    }
}
