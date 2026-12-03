<?php use App\Core\Security; ?>
<div class="page-heading">
    <div><p class="eyebrow">Audit trail</p><h1>Stock movements</h1></div>
    <button class="button primary" type="button" id="showMovementForm">Record movement</button>
</div>

<dialog id="movementDialog" class="modal">
    <form method="post" action="index.php?page=movement-store" class="form-grid">
        <div class="modal-heading"><h2>Stock movement</h2><button type="button" class="icon-button" data-close="movementDialog" aria-label="Close">×</button></div>
        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
        <label>Product
            <select name="product_id" required>
                <option value="">Select product</option>
                <?php foreach ($products as $product): ?><option value="<?= (int) $product['product_id'] ?>"><?= Security::escape($product['name']) ?> (<?= (int) $product['current_stock'] ?> available)</option><?php endforeach; ?>
            </select>
        </label>
        <label>Movement type
            <select name="type" required><option value="in">Stock in</option><option value="out">Stock out</option></select>
        </label>
        <label>Quantity<input type="number" name="quantity" min="1" step="1" required></label>
        <label>Supplier <span class="optional">(optional)</span>
            <select name="supplier_id"><option value="">No supplier</option><?php foreach ($suppliers as $supplier): ?><option value="<?= (int) $supplier['supplier_id'] ?>"><?= Security::escape($supplier['name']) ?></option><?php endforeach; ?></select>
        </label>
        <label>Movement date<input type="datetime-local" name="movement_date" value="<?= date('Y-m-d\TH:i') ?>" required></label>
        <button class="button primary" type="submit">Record movement</button>
    </form>
</dialog>

<section class="metric-grid movement-summary" aria-label="Stock movement summary">
    <article class="metric movement-in-summary"><span class="movement-label"><i class="movement-dot in" aria-hidden="true"></i>Stock in</span><strong class="report-in">+<?= number_format((int) $movementSummary['stock_in']) ?></strong><small>Units received</small></article>
    <article class="metric movement-out-summary"><span class="movement-label"><i class="movement-dot out" aria-hidden="true"></i>Stock out</span><strong class="report-out">-<?= number_format((int) $movementSummary['stock_out']) ?></strong><small>Units issued</small></article>
    <article class="metric movement-remaining-summary"><span>Remaining in stock</span><strong><?= number_format((int) $movementSummary['stock_remaining']) ?></strong><small>Current available units</small></article>
</section>

<section class="movement-grid">
    <article class="panel">
        <div class="panel-heading"><h2>Stock in</h2><span><?= count($stockIn) ?> records</span></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Date</th><th>Product</th><th>Quantity</th><th>Supplier</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (!$stockIn): ?><tr><td colspan="5" class="empty">No stock-in movements recorded.</td></tr><?php endif; ?>
                <?php foreach ($stockIn as $movement): ?>
                    <tr>
                        <td><?= Security::escape(date('M j, Y H:i', strtotime($movement['movement_date']))) ?></td>
                        <td><strong><?= Security::escape($movement['product_name']) ?></strong><small><?= Security::escape($movement['sku']) ?></small></td>
                        <td><strong class="report-in">+<?= (int) $movement['quantity'] ?></strong></td>
                        <td><?= Security::escape($movement['supplier_name'] ?: '—') ?></td>
                        <td>
                            <a class="button secondary" href="index.php?page=movement-edit&amp;id=<?= (int) $movement['movement_id'] ?>">Edit</a>
                            <form method="post" action="index.php?page=movement-delete" data-confirm="Delete this stock movement?">
                                <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                                <input type="hidden" name="movement_id" value="<?= (int) $movement['movement_id'] ?>">
                                <button class="button secondary" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="panel">
        <div class="panel-heading"><h2>Stock out</h2><span><?= count($stockOut) ?> records</span></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Date</th><th>Product</th><th>Quantity</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (!$stockOut): ?><tr><td colspan="4" class="empty">No stock-out movements recorded.</td></tr><?php endif; ?>
                <?php foreach ($stockOut as $movement): ?>
                    <tr>
                        <td><?= Security::escape(date('M j, Y H:i', strtotime($movement['movement_date']))) ?></td>
                        <td><strong><?= Security::escape($movement['product_name']) ?></strong><small><?= Security::escape($movement['sku']) ?></small></td>
                        <td><strong class="report-out">-<?= (int) $movement['quantity'] ?></strong></td>
                        <td>
                            <a class="button secondary" href="index.php?page=movement-edit&amp;id=<?= (int) $movement['movement_id'] ?>">Edit</a>
                            <form method="post" action="index.php?page=movement-delete" data-confirm="Delete this stock movement?">
                                <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                                <input type="hidden" name="movement_id" value="<?= (int) $movement['movement_id'] ?>">
                                <button class="button secondary" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>
