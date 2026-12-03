<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Stock
{
    public function __construct(private PDO $db) {}

    public function movements(int $limit = 100): array
    {
        $statement = $this->db->prepare(
            'SELECT sm.*, p.name AS product_name, p.sku, s.name AS supplier_name
             FROM stock_movements sm
             JOIN products p ON p.product_id = sm.product_id
             LEFT JOIN suppliers s ON s.supplier_id = sm.supplier_id
             ORDER BY sm.movement_date DESC, sm.movement_id DESC
             LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public function findMovement(int $movementId): array|false
    {
        $statement = $this->db->prepare(
            'SELECT sm.*, p.name AS product_name, p.sku, s.name AS supplier_name
             FROM stock_movements sm
             JOIN products p ON p.product_id = sm.product_id
             LEFT JOIN suppliers s ON s.supplier_id = sm.supplier_id
             WHERE sm.movement_id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $movementId]);
        return $statement->fetch();
    }

    public function summary(): array
    {
        $statement = $this->db->query(
            "SELECT
                COALESCE(SUM(CASE WHEN type = 'in' THEN quantity ELSE 0 END), 0) AS stock_in,
                COALESCE(SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END), 0) AS stock_out,
                (SELECT COALESCE(SUM(current_stock), 0) FROM stock_levels) AS stock_remaining
             FROM stock_movements"
        );
        return $statement->fetch();
    }

    public function create(array $data): void
    {
        $this->db->beginTransaction();

        try {
            $productStatement = $this->db->prepare(
                'SELECT product_id FROM products WHERE product_id = :id FOR UPDATE'
            );
            $productStatement->execute(['id' => $data['product_id']]);
            if ($productStatement->fetchColumn() === false) {
                throw new \InvalidArgumentException('The selected product no longer exists.');
            }

            if ($data['type'] === 'out') {
                $statement = $this->db->prepare('SELECT current_stock FROM stock_levels WHERE product_id = :id');
                $statement->execute(['id' => $data['product_id']]);
                $stock = $statement->fetchColumn();

                if ($stock === false || (int) $stock < $data['quantity']) {
                    $this->db->rollBack();
                    throw new \InvalidArgumentException('Insufficient stock for this movement.');
                }
            }

            $statement = $this->db->prepare(
                'INSERT INTO stock_movements (product_id, type, quantity, movement_date, supplier_id)
                 VALUES (:product_id, :type, :quantity, :movement_date, :supplier_id)' 
            );
            $statement->execute([
                'product_id' => $data['product_id'],
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'movement_date' => $data['movement_date'],
                'supplier_id' => $data['supplier_id'] ?: null,
            ]);

            $this->db->commit();
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function update(int $movementId, array $data): void
    {
        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare('SELECT * FROM stock_movements WHERE movement_id = :id FOR UPDATE');
            $statement->execute(['id' => $movementId]);
            $existing = $statement->fetch();
            if (!$existing) {
                throw new \InvalidArgumentException('The selected stock movement no longer exists.');
            }

            $this->lockProducts([(int) $existing['product_id'], (int) $data['product_id']]);
            $oldProductStock = $this->currentStock((int) $existing['product_id']);
            $stockAfterRemoval = $oldProductStock - $this->signedQuantity($existing['type'], (int) $existing['quantity']);
            if ($stockAfterRemoval < 0) {
                throw new \InvalidArgumentException('This correction would leave the original product with negative stock.');
            }

            $newProductStock = (int) $data['product_id'] === (int) $existing['product_id']
                ? $stockAfterRemoval
                : $this->currentStock((int) $data['product_id']);
            if ($data['type'] === 'out' && $newProductStock < (int) $data['quantity']) {
                throw new \InvalidArgumentException('Insufficient stock for this movement.');
            }

            $statement = $this->db->prepare(
                'UPDATE stock_movements
                 SET product_id = :product_id, type = :type, quantity = :quantity,
                     movement_date = :movement_date, supplier_id = :supplier_id
                 WHERE movement_id = :movement_id'
            );
            $statement->execute([
                'product_id' => $data['product_id'],
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'movement_date' => $data['movement_date'],
                'supplier_id' => $data['supplier_id'] ?: null,
                'movement_id' => $movementId,
            ]);

            $this->db->commit();
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function delete(int $movementId): void
    {
        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare('SELECT * FROM stock_movements WHERE movement_id = :id FOR UPDATE');
            $statement->execute(['id' => $movementId]);
            $movement = $statement->fetch();
            if (!$movement) {
                throw new \InvalidArgumentException('The selected stock movement no longer exists.');
            }

            $productId = (int) $movement['product_id'];
            $this->lockProducts([$productId]);
            $stockAfterRemoval = $this->currentStock($productId)
                - $this->signedQuantity($movement['type'], (int) $movement['quantity']);
            if ($stockAfterRemoval < 0) {
                throw new \InvalidArgumentException('This movement cannot be deleted because it would leave stock negative.');
            }

            $statement = $this->db->prepare('DELETE FROM stock_movements WHERE movement_id = :id');
            $statement->execute(['id' => $movementId]);
            $this->db->commit();
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    private function lockProducts(array $productIds): void
    {
        $productIds = array_values(array_unique($productIds));
        sort($productIds, SORT_NUMERIC);

        $statement = $this->db->prepare('SELECT product_id FROM products WHERE product_id = :id FOR UPDATE');
        foreach ($productIds as $productId) {
            $statement->execute(['id' => $productId]);
            if ($statement->fetchColumn() === false) {
                throw new \InvalidArgumentException('The selected product no longer exists.');
            }
        }
    }

    private function currentStock(int $productId): int
    {
        $statement = $this->db->prepare('SELECT current_stock FROM stock_levels WHERE product_id = :id');
        $statement->execute(['id' => $productId]);
        $stock = $statement->fetchColumn();
        if ($stock === false) {
            throw new \InvalidArgumentException('The selected product no longer exists.');
        }

        return (int) $stock;
    }

    private function signedQuantity(string $type, int $quantity): int
    {
        return $type === 'in' ? $quantity : -$quantity;
    }
}
