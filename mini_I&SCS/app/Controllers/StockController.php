<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Supplier;

final class StockController extends BaseController
{
    public function index(): void
    {
        $stock = new Stock($this->db);
        $movements = $stock->movements();
        $this->render('movements/index', [
            'movements' => $movements,
            'stockIn' => array_values(array_filter($movements, fn(array $movement): bool => $movement['type'] === 'in')),
            'stockOut' => array_values(array_filter($movements, fn(array $movement): bool => $movement['type'] === 'out')),
            'movementSummary' => $stock->summary(),
            'products' => (new Product($this->db))->all(),
            'suppliers' => (new Supplier($this->db))->all(),
        ]);
    }

    public function edit(): void
    {
        $movementId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($movementId === false || $movementId < 1) {
            $_SESSION['flash_error'] = 'Select a valid stock movement to edit.';
            $this->redirect('movements');
        }

        $stock = new Stock($this->db);
        $movement = $stock->findMovement((int) $movementId);
        if (!$movement) {
            $_SESSION['flash_error'] = 'The selected stock movement no longer exists.';
            $this->redirect('movements');
        }

        $this->render('movements/edit', [
            'movement' => $movement,
            'products' => (new Product($this->db))->all(),
            'suppliers' => (new Supplier($this->db))->all(),
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $_SESSION['flash_error'] = 'Invalid or missing security token.';
            $this->redirect('movements');
        }

        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        $type = (string) ($_POST['type'] ?? '');
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $movementDate = trim((string) ($_POST['movement_date'] ?? date('Y-m-d\TH:i')));
        $supplierId = filter_var($_POST['supplier_id'] ?? null, FILTER_VALIDATE_INT);

        if ($productId === false || $productId < 1 || !in_array($type, ['in', 'out'], true) || $quantity === false || $quantity < 1) {
            $_SESSION['flash_error'] = 'Select a product and enter a valid movement.';
            $this->redirect('movements');
        }

        $movementDate = str_replace('T', ' ', $movementDate);
        if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $movementDate)) {
            $_SESSION['flash_error'] = 'Enter a valid stock movement date.';
            $this->redirect('movements');
        }

        try {
            (new Stock($this->db))->create([
                'product_id' => $productId,
                'type' => $type,
                'quantity' => $quantity,
                'movement_date' => $movementDate,
                'supplier_id' => $supplierId === false ? null : $supplierId,
            ]);
            $_SESSION['flash_success'] = 'Stock ' . ($type === 'in' ? 'in' : 'out') . ' movement recorded successfully.';
        } catch (\InvalidArgumentException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
        }

        $this->redirect('movements');
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $_SESSION['flash_error'] = 'Invalid or missing security token.';
            $this->redirect('movements');
        }

        $movementId = filter_var($_POST['movement_id'] ?? null, FILTER_VALIDATE_INT);
        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        $type = (string) ($_POST['type'] ?? '');
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $movementDate = trim((string) ($_POST['movement_date'] ?? ''));
        $supplierId = filter_var($_POST['supplier_id'] ?? null, FILTER_VALIDATE_INT);

        if (
            $movementId === false || $movementId < 1
            || $productId === false || $productId < 1
            || !in_array($type, ['in', 'out'], true)
            || $quantity === false || $quantity < 1
            || !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $movementDate)
        ) {
            $_SESSION['flash_error'] = 'Enter a valid product, movement type, quantity, and date.';
            $this->redirect('movements');
        }

        try {
            (new Stock($this->db))->update((int) $movementId, [
                'product_id' => (int) $productId,
                'type' => $type,
                'quantity' => (int) $quantity,
                'movement_date' => str_replace('T', ' ', $movementDate),
                'supplier_id' => $supplierId === false ? null : $supplierId,
            ]);
            $_SESSION['flash_success'] = 'Stock movement updated successfully.';
        } catch (\InvalidArgumentException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
        }

        $this->redirect('movements');
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $_SESSION['flash_error'] = 'Invalid or missing security token.';
            $this->redirect('movements');
        }

        $movementId = filter_var($_POST['movement_id'] ?? null, FILTER_VALIDATE_INT);
        if ($movementId === false || $movementId < 1) {
            $_SESSION['flash_error'] = 'Select a valid stock movement to delete.';
            $this->redirect('movements');
        }

        try {
            (new Stock($this->db))->delete((int) $movementId);
            $_SESSION['flash_success'] = 'Stock movement deleted successfully.';
        } catch (\InvalidArgumentException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
        }

        $this->redirect('movements');
    }
}
