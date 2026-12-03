<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class User
{
    public function __construct(private PDO $db) {}

    public function findByEmail(string $email): array|false
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        return $statement->fetch();
    }

    public function findById(int $userId): array|false
    {
        $statement = $this->db->prepare(
            'SELECT user_id, username, email, role, created_at
             FROM users
             WHERE user_id = :user_id
             LIMIT 1'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetch();
    }

    public function createStaff(string $username, string $email, string $passwordHash): void
    {
        $statement = $this->db->prepare(
            "INSERT INTO users (username, email, password_hash, role)
             VALUES (:username, :email, :password_hash, 'staff')"
        );
        $statement->execute([
            'username' => $username,
            'email' => $email,
            'password_hash' => $passwordHash,
        ]);
    }
}
