<?php

namespace Models;

class ReponseContact extends \Core\Model
{
    protected string $table = 'reponses_contacts';

    // ─── Lecture ──────────────────────────────────────────────────────────────

    public function getByContactId(int $contactId): array
    {
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE contact_id = ?
             ORDER BY date_reponse ASC",
            [$contactId]
        )->fetchAll();
    }

    public function getById(int $id): array|false
    {
        return $this->findById($id);
    }

    public function countForContact(int $contactId): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE contact_id = ?",
            [$contactId]
        )->fetchColumn();
    }

    // ─── Écriture ─────────────────────────────────────────────────────────────

    /**
     * Enregistre une réponse envoyée à un contact.
     * Retourne l'ID de la réponse créée.
     */
    public function create(array $data): int
    {
        $this->query(
            "INSERT INTO {$this->table} (contact_id, sujet, contenu, date_reponse)
             VALUES (?, ?, ?, NOW())",
            [
                (int) $data['contact_id'],
                $data['sujet'],
                $data['contenu'],
            ]
        );

        return (int) $this->lastInsertId();
    }
}
