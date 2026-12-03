<?php use App\Core\Security; ?>
<div class="page-heading">
    <div><p class="eyebrow">Catalog</p><h1>Products</h1></div>
</div>

<section class="toolbar">
    <label class="search-box">Search products
        <input type="search" id="productSearch" placeholder="SKU, name or category" autocomplete="off">
    </label>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <button class="button primary" type="button" id="showProductForm">Add product</button>
    <?php endif; ?>
</section>

<?php if ($_SESSION['user']['role'] === 'admin'): ?>
<dialog id="productDialog" class="modal">
    <form method="post" action="index.php?page=product-store" class="form-grid">
        <div class="modal-heading"><h2>New product</h2><button type="button" class="icon-button" data-close="productDialog" aria-label="Close">×</button></div>
        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
        <label>SKU<input name="sku" required maxlength="100"></label>
        <label>Name<input name="name" required maxlength="255"></label>
        <label>Category<input name="category" maxlength="100"></label>
        <label>Unit price<input type="number" name="unit_price" min="0" step="0.01" required></label>
        <label>Reorder level<input type="number" name="reorder_level" min="0" step="1" value="0" required></label>
        <button class="button primary" type="submit">Save product</button>
    </form>
</dialog>
<?php endif; ?>

<section class="panel">
    <div class="table-wrap">
        <table id="productTable">
            <thead><tr><th>Product</th><th>Category</th><th>Unit price</th><th>Available</th><th>Reorder at</th><th>Status</th></tr></thead>
            <tbody>
            <?php if (!$products): ?><tr><td colspan="6" class="empty">No products recorded. <?= $_SESSION['user']['role'] === 'admin' ? 'Add a product to start your catalogue.' : 'An administrator can add products.' ?></td></tr><?php endif; ?>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><strong><?= Security::escape($product['name']) ?></strong><small><?= Security::escape($product['sku']) ?></small></td>
                    <td><?= Security::escape($product['category'] ?: 'Uncategorized') ?></td>
                    <td>RWF <?= number_format((float) $product['unit_price'], 2) ?></td>
                    <td><?= (int) $product['current_stock'] ?></td>
                    <td><?= (int) $product['reorder_level'] ?></td>
                    <td><?php if ((int) $product['current_stock'] <= (int) $product['reorder_level']): ?><span class="badge danger">Low</span><?php else: ?><span class="badge success">Healthy</span><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
