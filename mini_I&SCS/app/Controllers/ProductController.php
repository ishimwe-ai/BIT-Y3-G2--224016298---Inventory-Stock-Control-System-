<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\Product;

final class ProductController extends BaseController
{
    public function index(): void
    {
        $this->render('products/index', ['products' => (new Product($this->db))->all()]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $_SESSION['flash_error'] = 'Invalid or missing security token.';
            $this->redirect('products');
        }

        $sku = trim((string) ($_POST['sku'] ?? ''));
        $name = trim((string) ($_POST['name'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? ''));
        $unitPrice = filter_var($_POST['unit_price'] ?? null, FILTER_VALIDATE_FLOAT);
        $reorderLevel = filter_var($_POST['reorder_level'] ?? null, FILTER_VALIDATE_INT);

        if ($sku === '' || $name === '' || $unitPrice === false || $unitPrice < 0 || $reorderLevel === false || $reorderLevel < 0) {
            $_SESSION['flash_error'] = 'Complete all product fields with valid positive values.';
            $this->redirect('products');
        }

        try {
            (new Product($this->db))->create([
                'sku' => $sku,
                'name' => $name,
                'category' => $category,
                'unit_price' => $unitPrice,
                'reorder_level' => $reorderLevel,
            ]);
            $_SESSION['flash_success'] = 'Product added successfully.';
        } catch (\PDOException $exception) {
            $_SESSION['flash_error'] = 'Product could not be added. The SKU may already exist.';
        }

        $this->redirect('products');
    }
}
