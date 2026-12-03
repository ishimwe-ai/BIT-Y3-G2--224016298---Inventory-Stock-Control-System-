<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Product
{
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db->query('SELECT * FROM stock_levels ORDER BY name')->fetchAll();
    }

    public function search(string $term): array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM stock_levels
             WHERE sku LIKE :term OR name LIKE :term OR category LIKE :term
             ORDER BY name LIMIT 10'
        );
        $statement->execute(['term' => '%' . $term . '%']);
        return $statement->fetchAll();
    }

    public function create(array $data): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO products (sku, name, category, unit_price, reorder_level)
             VALUES (:sku, :name, :category, :unit_price, :reorder_level)' 
        );
        $statement->execute([
            'sku' => $data['sku'],
            'name' => $data['name'],
            'category' => $data['category'],
            'unit_price' => $data['unit_price'],
            'reorder_level' => $data['reorder_level'],
        ]);
    }

    public function find(int $productId): array|false
    {
        $statement = $this->db->prepare('SELECT * FROM stock_levels WHERE product_id = :id LIMIT 1');
        $statement->execute(['id' => $productId]);
        return $statement->fetch();
    }
}
