<?php

namespace Models;

class Contact extends \Core\Model
{
    protected string $table = 'contacts';

    // ─── Lecture ──────────────────────────────────────────────────────────────

    public function getAll(): array
    {
        return $this->query(
            "SELECT * FROM {$this->table} ORDER BY date_creation DESC"
        )->fetchAll();
    }

    public function getById(int $id): array|false
    {
        return $this->findById($id);
    }

    public function getByStatut(string $statut): array
    {
        return $this->query(
            "SELECT * FROM {$this->table} WHERE statut = ? ORDER BY date_creation DESC",
            [$statut]
        )->fetchAll();
    }

    public function search(string $term): array
    {
        $like = '%' . $term . '%';
        return $this->query(
            "SELECT * FROM {$this->table}
             WHERE prenom LIKE ? OR nom LIKE ? OR email LIKE ? OR message LIKE ?
             ORDER BY date_creation DESC",
            [$like, $like, $like, $like]
        )->fetchAll();
    }

    // ─── Statistiques (dashboard) ─────────────────────────────────────────────

    public function getStats(): array
    {
        $row = $this->query(
            "SELECT
                COUNT(*)                     AS total,
                SUM(statut = 'nouveau')      AS nouveau,
                SUM(statut = 'lu')           AS lu,
                SUM(statut = 'repondu')      AS repondu,
                SUM(statut = 'archive')      AS archive
             FROM {$this->table}"
        )->fetch();

        return array_map('intval', $row);
    }

    // ─── Écriture ─────────────────────────────────────────────────────────────

    public function create(array $data): int
    {
        $this->query(
            "INSERT INTO {$this->table}
                (prenom, nom, email, type_projet, budget, message, statut, ip, date_creation)
             VALUES (?, ?, ?, ?, ?, ?, 'nouveau', ?, NOW())",
            [
                $data['prenom'],
                $data['nom'],
                $data['email'],
                $data['type_projet'],
                $data['budget'] ?? '',
                $data['message'],
                $data['ip'],
            ]
        );

        return (int) $this->lastInsertId();
    }

    // ─── Statuts ──────────────────────────────────────────────────────────────

    public function updateStatut(int $id, string $statut): bool
    {
        $allowed = ['nouveau', 'lu', 'repondu', 'archive'];
        if (!in_array($statut, $allowed, true)) {
            return false;
        }

        return $this->query(
            "UPDATE {$this->table} SET statut = ? WHERE id = ?",
            [$statut, $id]
        )->rowCount() > 0;
    }

    /**
     * Passe en 'lu' uniquement si le message est encore 'nouveau'.
     * Appelé automatiquement à l'ouverture d'un message.
     */
    public function markAsRead(int $id): void
    {
        $this->query(
            "UPDATE {$this->table} SET statut = 'lu' WHERE id = ? AND statut = 'nouveau'",
            [$id]
        );
    }

    public function archive(int $id): bool
    {
        return $this->updateStatut($id, 'archive');
    }

    // ─── Suppression avec cascade manuelle ───────────────────────────────────

    public function delete(int $id): bool
    {
        $this->db->beginTransaction();
        try {
            $this->query(
                "DELETE FROM reponses_contacts WHERE contact_id = ?",
                [$id]
            );
            $result = parent::delete($id);
            $this->db->commit();
            return $result;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
