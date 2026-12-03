<?php use App\Core\Security; ?>
<div class="login-layout">
    <section class="login-panel">
        <div class="login-brand"><span class="brand-mark">IS</span><strong>Inventory Control</strong></div>
        <h1>Sign in</h1>
        <p class="muted">Sign in to manage products, suppliers, stock levels, and movement records.</p>
        <form method="post" action="index.php?page=login" class="form-stack" id="loginForm">
            <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
            <label>Email
                <input type="email" name="email" required autocomplete="email" maxlength="255">
            </label>
            <label>Password
                <input type="password" name="password" required minlength="8" autocomplete="current-password">
            </label>
            <button class="button primary" type="submit">Sign in</button>
        </form>
        <p class="login-help">New here? <a href="index.php?page=register">Create a staff account</a>.</p>
        <p class="login-help"><a href="index.php?page=about">About</a> · <a href="index.php?page=contact">Contact</a> · <a href="index.php?page=home">Home</a></p>
    </section>
    <aside class="login-accent" aria-hidden="true">
        <div>
            <span>Inventory overview</span>
            <strong>Track every movement.</strong>
        </div>
    </aside>
</div>
