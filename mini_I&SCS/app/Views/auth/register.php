<?php use App\Core\Security; ?>
<div class="login-layout">
    <section class="login-panel">
        <div class="login-brand"><span class="brand-mark">IS</span><strong>Inventory Control</strong></div>
        <h1>Create account</h1>
        <p class="muted">Register for a staff account to access inventory tools.</p>
        <form method="post" action="index.php?page=register" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
            <label>Username
                <input type="text" name="username" required maxlength="100" autocomplete="username" value="<?= Security::escape($old['username'] ?? '') ?>">
            </label>
            <label>Email
                <input type="email" name="email" required maxlength="255" autocomplete="email" value="<?= Security::escape($old['email'] ?? '') ?>">
            </label>
            <label>Password (8–72 bytes)
                <input type="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password">
            </label>
            <label>Confirm password
                <input type="password" name="password_confirmation" required minlength="8" maxlength="72" autocomplete="new-password">
            </label>
            <button class="button primary" type="submit">Register as staff</button>
        </form>
        <p class="login-help">Already registered? <a href="index.php?page=login">Sign in</a>.</p>
    </section>
    <aside class="login-accent" aria-hidden="true">
        <div>
            <span>Inventory &amp; Stock Control</span>
            <strong>Work with confidence.</strong>
        </div>
    </aside>
</div>
