<?php
namespace App\Core;

abstract class Model {
    protected Database $db;
    protected string $table = '';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findAll(string $where = '', array $params = [], string $order = 'id DESC', int $limit = 0): array {
        $sql = "SELECT * FROM {$this->table}";
        if ($where) $sql .= " WHERE {$where}";
        $sql .= " ORDER BY {$order}";
        if ($limit > 0) $sql .= " LIMIT {$limit}";
        return $this->db->fetchAll($sql, $params);
    }

    public function findById(int $id): ?array {
        return $this->db->fetchOne("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
    }

    public function count(string $where = '', array $params = []): int {
        $sql = "SELECT COUNT(*) as cnt FROM {$this->table}";
        if ($where) $sql .= " WHERE {$where}";
        $row = $this->db->fetchOne($sql, $params);
        return (int)($row['cnt'] ?? 0);
    }

    public function delete(int $id): bool {
        return $this->db->execute("DELETE FROM {$this->table} WHERE id = ?", [$id]);
    }
}
