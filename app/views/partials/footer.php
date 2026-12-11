<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-brand">
            <a class="brand" href="<?= Auth::check() ? Auth::landingPath() : '/' ?>" aria-label="Pen &amp; Inc, accueil">
                <span class="brand-mark icon-pencil" aria-hidden="true"></span>
                <span class="brand-name">Pen <i>&amp;</i> Inc<span class="brand-dot">.</span>
                    <small>Together 4EVA</small>
                </span>
            </a>
            <p>De belles idées commencent sur une belle page.</p>
        </div>

        <nav class="footer-column" aria-label="Liens utiles">
            <h2>Liens utiles</h2>
            <?php if (Auth::hasRole([2, 3])): ?>
                <a href="/customers">Espace clients</a>
                <a href="/customers/new">Ajouter un client</a>
            <?php elseif (Auth::check()): ?>
                <a href="/index">Accueil</a>
            <?php else: ?>
                <a href="/login">Se connecter</a>
            <?php endif; ?>
        </nav>

        <nav class="footer-column" aria-label="Votre compte">
            <h2>Votre compte</h2>
            <?php if (Auth::check()): ?>
                <a href="/logout">Déconnexion</a>
            <?php else: ?>
                <a href="/login">Connexion</a>
                <a href="/register">Créer un compte</a>
            <?php endif; ?>
        </nav>

        <div class="footer-note">
            <h2>Pen &amp; Inc</h2>
            <p>Merci de faire partie de notre communauté créative.</p>
        </div>
    </div>
    <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> Pen &amp; Inc. Tous droits réservés.</span>
        <span>Imaginé pour les ceux qui aiment les jolis carnets.</span>
    </div>
</footer>
