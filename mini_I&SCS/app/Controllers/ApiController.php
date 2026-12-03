<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Product;

final class ApiController extends BaseController
{
    public function products(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $term = trim((string) ($_GET['q'] ?? ''));

        if (mb_strlen($term) > 100) {
            http_response_code(400);
            echo json_encode(['error' => 'Search term is too long.'], JSON_UNESCAPED_SLASHES);
            return;
        }

        echo json_encode(
            (new Product($this->db))->search($term),
            JSON_UNESCAPED_SLASHES
        );
    }
}
