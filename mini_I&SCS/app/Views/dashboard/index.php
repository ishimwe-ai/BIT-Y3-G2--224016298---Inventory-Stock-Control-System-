<?php
use App\Core\Security;
$isAdmin = $_SESSION['user']['role'] === 'admin';
$hasProducts = (int) $counts['products'] > 0;
$hasMovements = (int) $counts['movements'] > 0;
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Operations</p>
        <h1>Inventory dashboard</h1>
    </div>
    <a class="button primary" href="index.php?page=movements">Record movement</a>
</div>

<section class="metric-grid" aria-label="Inventory summary">
    <article class="metric"><span>Products</span><strong><?= (int) $counts['products'] ?></strong></article>
    <article class="metric"><span>Suppliers</span><strong><?= (int) $counts['suppliers'] ?></strong></article>
    <article class="metric"><span>Units in stock</span><strong><?= number_format((int) $stockSummary['stock_units']) ?></strong></article>
    <article class="metric"><span>Stock movements</span><strong><?= number_format((int) $counts['movements']) ?></strong></article>
    <article class="metric alert-metric"><span>Low stock</span><strong><?= (int) $counts['low_stock'] ?></strong></article>
    <article class="metric value-metric"><span>Stock value at unit price</span><strong>RWF <?= number_format((float) $stockSummary['inventory_value'], 0) ?></strong><small>Current units × product unit price</small></article>
</section>

<section class="guide-panel" aria-labelledby="guideTitle">
    <div class="guide-heading">
        <div>
            <p class="eyebrow">Quick guide</p>
            <h2 id="guideTitle">How to use your inventory system</h2>
            <p>Follow these steps to keep stock records accurate. You are signed in as <?= $isAdmin ? 'an administrator' : 'a staff member' ?>.</p>
        </div>
    </div>
    <div class="guide-steps">
        <article class="guide-step">
            <span class="guide-number">1</span>
            <div class="guide-step-content">
                <div class="guide-step-title"><h3>Set up the product catalogue</h3>
                    <?php if ($hasProducts): ?><span class="guide-status ready">Ready · <?= (int) $counts['products'] ?> products</span>
                    <?php elseif ($isAdmin): ?><span class="guide-status action">Start here</span>
                    <?php else: ?><span class="guide-status waiting">Admin setup needed</span><?php endif; ?>
                </div>
                <p><?php if ($isAdmin): ?>Add each product with a unique SKU and set its reorder level.<?php else: ?>Browse products here. Ask an administrator to add products if the catalogue is empty.<?php endif; ?></p>
                <a href="index.php?page=products"><?= $isAdmin && !$hasProducts ? 'Add your first product' : 'Open products' ?> <span aria-hidden="true">&rarr;</span></a>
            </div>
        </article>
        <article class="guide-step">
            <span class="guide-number">2</span>
            <div class="guide-step-content">
                <div class="guide-step-title"><h3>Keep supplier details handy</h3><span class="guide-status optional"><?= (int) $counts['suppliers'] > 0 ? 'Optional · ' . (int) $counts['suppliers'] . ' available' : 'Optional · none added' ?></span></div>
                <p><?php if ($isAdmin): ?>Add suppliers to make it easier to record who supplied incoming stock.<?php else: ?>View supplier contacts. Supplier details can optionally be attached to incoming stock movements.<?php endif; ?></p>
                <a href="index.php?page=suppliers"><?= $isAdmin ? 'Manage suppliers' : 'View suppliers' ?> <span aria-hidden="true">&rarr;</span></a>
            </div>
        </article>
        <article class="guide-step">
            <span class="guide-number">3</span>
            <div class="guide-step-content">
                <div class="guide-step-title"><h3>Record every stock change</h3>
                    <?php if (!$hasProducts): ?><span class="guide-status waiting">Waiting for products</span>
                    <?php elseif ($hasMovements): ?><span class="guide-status ready"><?= number_format((int) $counts['movements']) ?> recorded</span>
                    <?php else: ?><span class="guide-status action">Next step</span><?php endif; ?>
                </div>
                <p>Choose a product, stock in or out, enter the quantity and date. Stock-out cannot exceed what is available.</p>
                <a href="index.php?page=movements">Open stock movements <span aria-hidden="true">&rarr;</span></a>
            </div>
        </article>
        <article class="guide-step">
            <span class="guide-number">4</span>
            <div class="guide-step-content">
                <div class="guide-step-title"><h3>Review alerts and activity</h3>
                    <?php if ((int) $counts['low_stock'] > 0): ?><span class="guide-status attention"><?= (int) $counts['low_stock'] ?> need attention</span>
                    <?php elseif ($hasProducts): ?><span class="guide-status ready">No low-stock alerts</span>
                    <?php else: ?><span class="guide-status waiting">Add products first</span><?php endif; ?>
                </div>
                <p>Low-stock alerts show products at or below their reorder level. Recent activity helps you check the latest recorded movements.</p>
                <a href="index.php?page=products">Review stock levels <span aria-hidden="true">&rarr;</span></a>
            </div>
        </article>
    </div>
</section>

<section class="dashboard-grid">
    <article class="panel">
        <div class="panel-heading"><h2>Low-stock alerts</h2><a href="index.php?page=products">View all</a></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Product</th><th>Available</th><th>Reorder at</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (!$lowStock): ?><tr><td colspan="4" class="empty"><?= $hasProducts ? 'No products are at or below their reorder level.' : 'Add products to begin monitoring stock levels.' ?></td></tr><?php endif; ?>
                <?php foreach ($lowStock as $item): ?>
                    <tr>
                        <td><strong><?= Security::escape($item['name']) ?></strong><small><?= Security::escape($item['sku']) ?></small></td>
                        <td><?= (int) $item['current_stock'] ?></td>
                        <td><?= (int) $item['reorder_level'] ?></td>
                        <td><span class="badge danger">Low</span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="panel">
        <div class="panel-heading"><h2>Recent activity</h2><a href="index.php?page=movements">Stock movements</a></div>
        <div class="activity-list">
        <?php if (!$recent): ?><p class="empty">Record a stock-in or stock-out to start the activity log.</p><?php endif; ?>
        <?php foreach ($recent as $item): ?>
            <div class="activity-item">
                <span class="movement <?= Security::escape($item['type']) ?>"><?= $item['type'] === 'in' ? '+' : '-' ?></span>
                <div><strong><?= Security::escape($item['product_name']) ?></strong><small><?= (int) $item['quantity'] ?> units · <?= Security::escape(date('M j, Y H:i', strtotime($item['movement_date']))) ?></small></div>
            </div>
        <?php endforeach; ?>
        </div>
    </article>
</section>
