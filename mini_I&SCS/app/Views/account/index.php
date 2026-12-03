<?php use App\Core\Security; ?>
<div class="page-heading">
    <div><p class="eyebrow">Personal details</p><h1>My account</h1></div>
</div>

<section class="account-card" aria-label="Account information">
    <div class="account-identity">
        <span class="account-avatar" aria-hidden="true"><?= Security::escape(strtoupper(substr($account['username'], 0, 1))) ?></span>
        <div>
            <p class="eyebrow">Signed-in user</p>
            <h2><?= Security::escape($account['username']) ?></h2>
            <span class="badge neutral"><?= Security::escape(ucfirst($account['role'])) ?> account</span>
        </div>
    </div>
    <dl class="account-details">
        <div><dt>Email address</dt><dd><?= Security::escape($account['email']) ?></dd></div>
        <div><dt>Account type</dt><dd><?= Security::escape(ucfirst($account['role'])) ?></dd></div>
        <div><dt>Member since</dt><dd><?= Security::escape(date('F j, Y', strtotime($account['created_at']))) ?></dd></div>
        <div><dt>Account ID</dt><dd>#<?= (int) $account['user_id'] ?></dd></div>
    </dl>
</section>
