<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Supplier
{
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db->query('SELECT * FROM suppliers ORDER BY name')->fetchAll();
    }

    public function create(array $data): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO suppliers (name, contact_person, phone, email)
             VALUES (:name, :contact_person, :phone, :email)' 
        );
        $statement->execute($data);
    }
}
