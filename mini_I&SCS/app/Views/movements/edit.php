<?php use App\Core\Security; ?>
<div class="page-heading">
    <div><p class="eyebrow">Stock movements</p><h1>Edit movement</h1></div>
    <a class="button secondary" href="index.php?page=movements">Back to movements</a>
</div>

<section class="panel edit-movement-panel">
    <form method="post" action="index.php?page=movement-update" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
        <input type="hidden" name="movement_id" value="<?= (int) $movement['movement_id'] ?>">
        <label>Product
            <select name="product_id" required>
                <?php foreach ($products as $product): ?>
                    <option value="<?= (int) $product['product_id'] ?>" <?= (int) $product['product_id'] === (int) $movement['product_id'] ? 'selected' : '' ?>>
                        <?= Security::escape($product['name']) ?> (<?= (int) $product['current_stock'] ?> available)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Movement type
            <select name="type" required>
                <option value="in" <?= $movement['type'] === 'in' ? 'selected' : '' ?>>Stock in</option>
                <option value="out" <?= $movement['type'] === 'out' ? 'selected' : '' ?>>Stock out</option>
            </select>
        </label>
        <label>Quantity
            <input type="number" name="quantity" min="1" step="1" value="<?= (int) $movement['quantity'] ?>" required>
        </label>
        <label>Supplier <span class="optional">(optional)</span>
            <select name="supplier_id">
                <option value="">No supplier</option>
                <?php foreach ($suppliers as $supplier): ?>
                    <option value="<?= (int) $supplier['supplier_id'] ?>" <?= (int) $supplier['supplier_id'] === (int) ($movement['supplier_id'] ?? 0) ? 'selected' : '' ?>>
                        <?= Security::escape($supplier['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Movement date
            <input type="datetime-local" name="movement_date" value="<?= Security::escape(date('Y-m-d\TH:i', strtotime($movement['movement_date']))) ?>" required>
        </label>
        <button class="button primary" type="submit">Save changes</button>
    </form>
</section>
