<?php

namespace Models;

class Admin extends \Core\Model
{
    protected string $table = 'admin';

    // ─── Authentification ─────────────────────────────────────────────────────

    /**
     * Vérifie les identifiants et retourne l'admin si valides, false sinon.
     * Le hash factice garantit un temps de réponse constant (anti-timing attack).
     */
    public function authenticate(string $email, string $password): array|false
    {
        $admin = $this->findByEmail($email);

        if (!$admin) {
            password_verify($password, '$2y$12$invalidhashfortimingprotect0000000000000000000000000');
            return false;
        }

        if (!password_verify($password, $admin['mot_de_passe'])) {
            return false;
        }

        return $admin;
    }

    // ─── Lecture ──────────────────────────────────────────────────────────────

    public function findByEmail(string $email): array|false
    {
        return $this->query(
            "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1",
            [$email]
        )->fetch();
    }

    public function findById(int $id): array|false
    {
        return parent::findById($id);
    }

    // ─── Utilitaire : créer le compte admin initial ───────────────────────────

    /**
     * À utiliser une seule fois via un script CLI ou une route de setup protégée.
     * Exemple : php setup_admin.php
     */
    public function create(string $nom, string $email, string $plainPassword): int
    {
        $hash = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 12]);

        $this->query(
            "INSERT INTO {$this->table} (nom, email, mot_de_passe, date_creation)
             VALUES (?, ?, ?, NOW())",
            [$nom, $email, $hash]
        );

        return (int) $this->lastInsertId();
    }
}
