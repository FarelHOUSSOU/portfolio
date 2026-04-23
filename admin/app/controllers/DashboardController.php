<?php

namespace Controllers;

use Models\Contact;

class DashboardController extends \Core\Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $contactModel = new Contact();
        $stats        = $contactModel->getStats();

        $this->render('dashboard/index', [
            'pageTitle' => 'Tableau de bord',
            'stats'     => $stats,
        ]);
    }
}
