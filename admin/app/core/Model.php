<?php

namespace Core;

use PDO;
use PDOStatement;

abstract class Model
{
    protected PDO $db;
    protected string $table = '';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    protected function findAll(string $orderBy = 'id DESC'): array
    {
        return $this->query(
            "SELECT * FROM {$this->table} ORDER BY {$orderBy}"
        )->fetchAll();
    }

    protected function findById(int $id): array|false
    {
        return $this->query(
            "SELECT * FROM {$this->table} WHERE id = ?",
            [$id]
        )->fetch();
    }

    protected function countAll(): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table}"
        )->fetchColumn();
    }

    protected function countWhere(string $column, string $value): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE {$column} = ?",
            [$value]
        )->fetchColumn();
    }

    protected function delete(int $id): bool
    {
        return $this->query(
            "DELETE FROM {$this->table} WHERE id = ?",
            [$id]
        )->rowCount() > 0;
    }

    protected function lastInsertId(): string
    {
        return $this->db->lastInsertId();
    }
}
