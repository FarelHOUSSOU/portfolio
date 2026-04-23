<?php

// ============================================================
// config.example.php — Modèle de configuration
//
// INSTRUCTIONS :
//   1. Copier ce fichier : cp config.example.php config.php
//   2. Remplir les valeurs ci-dessous
//   3. Ne jamais committer config.php (déjà dans .gitignore)
// ============================================================

// ─── Base de données ──────────────────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_NAME',    'portfolio');         // Nom de votre base MySQL
define('DB_USER',    'root');              // Utilisateur MySQL
define('DB_PASS',    '');                  // Mot de passe MySQL
define('DB_CHARSET', 'utf8mb4');

// ─── Application ─────────────────────────────────────────────────────────────
define('APP_URL',    'http://localhost/Portfolio'); // URL de base sans slash final
define('ADMIN_URL',  APP_URL . '/admin');
define('ADMIN_NAME', 'Votre Nom');                 // Affiché dans l'interface admin

// ─── SMTP — PHPMailer ─────────────────────────────────────────────────────────
//
// Pour Gmail :
//   1. Activer la validation en 2 étapes sur votre compte Google
//   2. Aller sur : myaccount.google.com/apppasswords
//   3. Créer un "App Password" pour "Mail"
//   4. Coller les 16 caractères dans SMTP_PASS
//
define('SMTP_HOST',       'smtp.gmail.com');
define('SMTP_PORT',       587);
define('SMTP_USER',       'votre_email@gmail.com');
define('SMTP_PASS',       'xxxx xxxx xxxx xxxx'); // App Password Gmail (16 car.)
define('SMTP_FROM_NAME',  'Votre Nom');
define('SMTP_FROM_EMAIL', 'votre_email@gmail.com');

// ─── Sécurité / Session ───────────────────────────────────────────────────────
define('SESSION_NAME',   'admin_portfolio');
define('SESSION_EXPIRY', 3600); // Durée d'inactivité avant déconnexion (secondes)
