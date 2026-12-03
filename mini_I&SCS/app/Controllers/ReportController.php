<?php

declare(strict_types=1);

namespace App\Controllers;

final class ReportController extends BaseController
{
    public function index(): void
    {
        $summary = $this->db->query(
            'SELECT COUNT(*) AS products,
                    COALESCE(SUM(current_stock), 0) AS stock_units,
                    COALESCE(SUM(current_stock * unit_price), 0) AS stock_value,
                    COALESCE(SUM(CASE WHEN current_stock <= reorder_level THEN 1 ELSE 0 END), 0) AS low_stock
             FROM stock_levels'
        )->fetch();
        $movementSummary = $this->db->query(
            "SELECT COUNT(*) AS movement_count,
                    COALESCE(SUM(CASE WHEN type = 'in' THEN quantity ELSE 0 END), 0) AS stock_in,
                    COALESCE(SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END), 0) AS stock_out
             FROM stock_movements"
        )->fetch();
        $products = $this->db->query(
            "SELECT sl.product_id, sl.sku, sl.name, sl.category, sl.current_stock, sl.reorder_level,
                    COALESCE(SUM(CASE WHEN sm.type = 'in' THEN sm.quantity ELSE 0 END), 0) AS stock_in,
                    COALESCE(SUM(CASE WHEN sm.type = 'out' THEN sm.quantity ELSE 0 END), 0) AS stock_out
             FROM stock_levels sl
             LEFT JOIN stock_movements sm ON sm.product_id = sl.product_id
             GROUP BY sl.product_id, sl.sku, sl.name, sl.category, sl.current_stock, sl.reorder_level
             ORDER BY (sl.current_stock <= sl.reorder_level) DESC, sl.name"
        )->fetchAll();

        $this->render('reports/index', compact('summary', 'movementSummary', 'products'));
    }
}
