<?php
namespace App\Models;

use App\Core\Model;

class User extends Model {
    protected string $table = 'users';

    public function create(array $data): int {
        $this->db->execute(
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)",
            [$data['name'], $data['email'], password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]), $data['role'] ?? 'operator']
        );
        return (int)$this->db->lastInsertId();
    }

    public function findByEmail(string $email): ?array {
        return $this->db->fetchOne("SELECT * FROM users WHERE email = ? AND is_active = 1", [$email]);
    }

    public function updateLastLogin(int $id): void {
        $this->db->execute("UPDATE users SET last_login = NOW() WHERE id = ?", [$id]);
    }

    public function emailExists(string $email): bool {
        return $this->count('email = ?', [$email]) > 0;
    }
}
