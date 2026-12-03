<?php

declare(strict_types=1);

namespace App\Controllers;

final class DashboardController extends BaseController
{
    public function index(): void
    {
        $counts = [
            'products' => (int) $this->db->query('SELECT COUNT(*) FROM products')->fetchColumn(),
            'suppliers' => (int) $this->db->query('SELECT COUNT(*) FROM suppliers')->fetchColumn(),
            'low_stock' => (int) $this->db->query('SELECT COUNT(*) FROM low_stock_alerts')->fetchColumn(),
            'movements' => (int) $this->db->query('SELECT COUNT(*) FROM stock_movements')->fetchColumn(),
        ];
        $stockSummary = $this->db->query(
            'SELECT COALESCE(SUM(current_stock), 0) AS stock_units,
                    COALESCE(SUM(current_stock * unit_price), 0) AS inventory_value
             FROM stock_levels'
        )->fetch();
        $lowStock = $this->db->query('SELECT * FROM low_stock_alerts ORDER BY current_stock ASC LIMIT 8')->fetchAll();
        $recent = $this->db->query(
            'SELECT sm.*, p.name AS product_name, p.sku
             FROM stock_movements sm JOIN products p ON p.product_id = sm.product_id
             ORDER BY movement_date DESC, movement_id DESC LIMIT 8'
        )->fetchAll();

        $this->render('dashboard/index', compact('counts', 'stockSummary', 'lowStock', 'recent'));
    }
}
