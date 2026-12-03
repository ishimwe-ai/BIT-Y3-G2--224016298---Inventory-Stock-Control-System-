<?php use App\Core\Security; ?>
<div class="page-heading">
    <div><p class="eyebrow">Inventory summary</p><h1>Reports</h1></div>
    <a class="button primary" href="index.php?page=movements">View stock movements</a>
</div>
<p class="report-intro">Review current stock, quantities received and issued, and products that have reached their reorder level.</p>

<section class="report-metrics" aria-label="Inventory report totals">
    <article class="metric"><span>Products</span><strong><?= (int) $summary['products'] ?></strong></article>
    <article class="metric"><span>Units currently in stock</span><strong><?= number_format((int) $summary['stock_units']) ?></strong></article>
    <article class="metric"><span>Units received</span><strong class="report-in"><?= number_format((int) $movementSummary['stock_in']) ?></strong></article>
    <article class="metric"><span>Units issued</span><strong class="report-out"><?= number_format((int) $movementSummary['stock_out']) ?></strong></article>
    <article class="metric alert-metric"><span>Products at reorder level</span><strong><?= (int) $summary['low_stock'] ?></strong></article>
    <article class="metric value-metric"><span>Stock value at unit price</span><strong>RWF <?= number_format((float) $summary['stock_value'], 0) ?></strong></article>
</section>

<section class="panel report-panel">
    <div class="panel-heading">
        <div><h2>Stock by product</h2><p>Received and issued quantities are totals from the movement history.</p></div>
        <span><?= number_format((int) $movementSummary['movement_count']) ?> movements · <?= count($products) ?> products</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Product</th><th>Category</th><th>Received</th><th>Issued</th><th>Available</th><th>Reorder at</th><th>Status</th></tr></thead>
            <tbody>
            <?php if (!$products): ?><tr><td colspan="7" class="empty">Add products and record stock movements to generate a report.</td></tr><?php endif; ?>
            <?php foreach ($products as $product): ?>
                <?php $isLow = (int) $product['current_stock'] <= (int) $product['reorder_level']; ?>
                <tr>
                    <td><strong><?= Security::escape($product['name']) ?></strong><small><?= Security::escape($product['sku']) ?></small></td>
                    <td><?= Security::escape($product['category'] ?: 'Uncategorized') ?></td>
                    <td><span class="report-in">+<?= number_format((int) $product['stock_in']) ?></span></td>
                    <td><span class="report-out">-<?= number_format((int) $product['stock_out']) ?></span></td>
                    <td><strong><?= number_format((int) $product['current_stock']) ?></strong></td>
                    <td><?= number_format((int) $product['reorder_level']) ?></td>
                    <td><span class="badge <?= $isLow ? 'danger' : 'success' ?>"><?= $isLow ? 'Low stock' : 'Healthy' ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
