<?php
$navigationUser = Auth::user();
$navigationPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$escapeNavigationValue = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>
<header class="site-header">
    <a class="brand" href="<?= $navigationUser ? Auth::landingPath() : '/' ?>" aria-label="Pen &amp; Inc, accueil">
        <span class="brand-mark icon-pencil" aria-hidden="true"></span>
        <span class="brand-name">Pen <i>&amp;</i> Inc<span class="brand-dot">.</span>
            <small>Together 4EVA</small>
        </span>
    </a>

    <!-- MOBILE -->
    <details class="nav-menu">
        <summary class="menu-toggle"><span class="icon-menu" aria-hidden="true"></span> <span>Menu</span></summary>
        <nav class="main-nav" id="primary-navigation" aria-label="Navigation principale">
            <?php if ($navigationUser): ?>
                <?php if (Auth::hasRole([2, 3])): ?>
                    <a href="/customers" class="<?= $navigationPath === '/customers' ? 'active' : '' ?>">Clients</a>
                    <a href="/customers/new" class="<?= $navigationPath === '/customers/new' ? 'active' : '' ?>">Ajouter un client</a>
                    <a href="/orders" class="<?= $navigationPath === '/orders' ? 'active' : '' ?>">Commandes</a>
                <?php else: ?>
                    <a href="/index" class="<?= $navigationPath === '/index' ? 'active' : '' ?>">Accueil</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="/login" class="<?= $navigationPath === '/login' ? 'active' : '' ?>">Connexion</a>
                <a href="/register" class="<?= $navigationPath === '/register' ? 'active' : '' ?>">Inscription</a>
            <?php endif; ?>

            <div class="dropdown category-dropdown mobile-category-dropdown">
                <button class="nav-link dropdown-toggle" type="button" id="mobile-category-dropdown"
                    data-dropdown-toggle aria-controls="mobile-category-menu" aria-expanded="false">
                    Catégories
                </button>
                <ul class="dropdown-menu" id="mobile-category-menu" aria-labelledby="mobile-category-dropdown">
                    <?php if (!empty($categoryList)): ?>
                        <?php foreach ($categoryList as $category): ?>
                            <li>
                                <a class="dropdown-item" href="/products?category=<?= $escape($category['id'] ?? '') ?>">
                                    <?= $escape($category['libelle'] ?? '') ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><span class="dropdown-item-text">Aucune catégorie trouvée</span></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </details>

    <!-- WEB -->
    <div class="main-nav">
        <div class="dropdown category-dropdown">
            <button class="nav-link dropdown-toggle" type="button" id="desktop-category-dropdown"
                data-dropdown-toggle aria-controls="desktop-category-menu" aria-expanded="false">
                Catégories
            </button>
            <ul class="dropdown-menu" id="desktop-category-menu" aria-labelledby="desktop-category-dropdown">
                <?php if (!empty($categoryList)): ?>
                    <?php foreach ($categoryList as $category): ?>
                        <li>
                            <a class="dropdown-item" href="/products?category=<?= $escape($category['id'] ?? '') ?>">
                                <?= $escape($category['libelle'] ?? '') ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li><span class="dropdown-item-text">Aucune catégorie trouvée</span></li>
                <?php endif; ?>
            </ul>
        </div>
        <a href="/products/list">Nos produits</a>
        <?php if (Auth::hasRole([2, 3])): ?>
            <a href="/orders" class="<?= $navigationPath === '/orders' ? 'active' : '' ?>">Commandes</a>
        <?php endif; ?>
    </div>

    <div class="header-actions">
        <div class="header-actions">
            <form class="search" role="search" method="get" action="/products/list">
                <input type="search" name="q" value="<?= $escape($navigationPath === '/products/list' ? ($_GET['q'] ?? '') : '') ?>" maxlength="100" placeholder="Rechercher un produit..." aria-label="Rechercher un produit">
                <button type="submit" aria-label="Rechercher"><span class="icon-search" aria-hidden="true"></span></button>
            </form>

            <a class="icon-link cart" href="/orders" aria-label="Mon panier"><span class="icon-cart" aria-hidden="true"></span><b>0</b></a>

            <?php if ($navigationUser): ?>
                <span class="header-user">
                    <?= $escapeNavigationValue($navigationUser['user_name'] ?? '') ?>
                </span>
                <a class="header-link" href="/logout">Déconnexion</a>
            <?php else: ?>
                <a class="header-link" href="/login">Se connecter<span aria-hidden="true"></span></a>
            <?php endif; ?>
        </div>


    </div>
</header>
<script src="/js/bootstrap.min.js" defer></script>
<script src="/js/navbar-dropdown.js" defer></script>