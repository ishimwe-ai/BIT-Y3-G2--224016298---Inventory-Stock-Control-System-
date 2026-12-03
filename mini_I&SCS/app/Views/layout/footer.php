<?php
$loggedIn = !empty($_SESSION['user']);
$footerLinks = $loggedIn
    ? [
        ['Products', 'products'],
        ['Stock movements', 'movements'],
        ['Reports', 'reports'],
    ]
    : [
        ['Learn about the system', 'about'],
        ['Create a staff account', 'register'],
        ['Sign in', 'login'],
    ];
?>
<?php if ($loggedIn): ?>
        </div>
<?php endif; ?>
<footer class="site-footer">
    <div class="site-footer-inner">
        <div class="site-footer-heading">
            <div>
                <p class="eyebrow">How it works</p>
                <h2>From product setup to stock insight</h2>
            </div>
            <p>Every stock movement updates product quantities, helping your team keep inventory records clear and current.</p>
        </div>
        <div class="footer-workflow">
            <article class="footer-step">
                <span>01</span>
                <div>
                    <h3>Set up products</h3>
                    <p>Maintain products, SKUs and reorder levels in the catalogue.</p>
                    <a href="index.php?page=<?= $footerLinks[0][1] ?>"><?= $footerLinks[0][0] ?> <span aria-hidden="true">&rarr;</span></a>
                </div>
            </article>
            <article class="footer-step">
                <span>02</span>
                <div>
                    <h3>Record stock changes</h3>
                    <p>Log stock coming in and going out to keep quantities accurate.</p>
                    <a href="index.php?page=<?= $footerLinks[1][1] ?>"><?= $footerLinks[1][0] ?> <span aria-hidden="true">&rarr;</span></a>
                </div>
            </article>
            <article class="footer-step">
                <span>03</span>
                <div>
                    <h3>Review and act</h3>
                    <p>Use dashboard totals and low-stock alerts to guide the next step.</p>
                    <a href="index.php?page=<?= $footerLinks[2][1] ?>"><?= $footerLinks[2][0] ?> <span aria-hidden="true">&rarr;</span></a>
                </div>
            </article>
        </div>
        <div class="footer-bottom">
            <a class="footer-brand" href="index.php?page=<?= $loggedIn ? 'dashboard' : 'home' ?>"><span class="brand-mark">IS</span> Inventory &amp; Stock Control</a>
            <nav aria-label="Footer navigation">
                <?php if ($loggedIn): ?>
                    <a href="index.php?page=account">My account</a>
                    <a href="index.php?page=reports">Reports</a>
                    <a href="index.php?page=about">About</a>
                    <a href="index.php?page=contact">Contact</a>
                    <a href="index.php?page=logout">Sign out</a>
                <?php else: ?>
                    <a href="index.php?page=about">About</a>
                    <a href="index.php?page=contact">Contact</a>
                    <a href="index.php?page=register">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</footer>
<?php if ($loggedIn): ?>
    </main>
</div>
<?php endif; ?>
<script src="assets/js/app.js" defer></script>
</body>
</html>
