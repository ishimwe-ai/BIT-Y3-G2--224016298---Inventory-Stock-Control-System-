<?php use App\Core\Security; ?>
<div class="page-heading">
    <div><p class="eyebrow">Network</p><h1>Suppliers</h1></div>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?><button class="button primary" type="button" id="showSupplierForm">Add supplier</button><?php endif; ?>
</div>

<?php if ($_SESSION['user']['role'] === 'admin'): ?>
<dialog id="supplierDialog" class="modal">
    <form method="post" action="index.php?page=supplier-store" class="form-grid">
        <div class="modal-heading"><h2>New supplier</h2><button type="button" class="icon-button" data-close="supplierDialog" aria-label="Close">×</button></div>
        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
        <label>Name<input name="name" required maxlength="255"></label>
        <label>Contact person<input name="contact_person" maxlength="255"></label>
        <label>Phone<input name="phone" maxlength="50"></label>
        <label>Email<input type="email" name="email" maxlength="255"></label>
        <button class="button primary" type="submit">Save supplier</button>
    </form>
</dialog>
<?php endif; ?>

<section class="supplier-grid">
<?php if (!$suppliers): ?><div class="panel empty">No suppliers recorded.</div><?php endif; ?>
<?php foreach ($suppliers as $supplier): ?>
    <article class="supplier-card">
        <div class="supplier-avatar"><?= strtoupper(substr(Security::escape($supplier['name']), 0, 1)) ?></div>
        <div><h2><?= Security::escape($supplier['name']) ?></h2>
        <p><?= Security::escape($supplier['contact_person'] ?: 'No contact assigned') ?></p></div>
        <dl>
            <div><dt>Phone</dt><dd><?= Security::escape($supplier['phone'] ?: '—') ?></dd></div>
            <div><dt>Email</dt><dd><?= Security::escape($supplier['email'] ?: '—') ?></dd></div>
        </dl>
    </article>
<?php endforeach; ?>
</section>
