<?php
$isConnected = Auth::check();
$currentUser = $isConnected ? Auth::user() : null;
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil | Pen &amp; Inc</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <?php require __DIR__ . '/../partials/navbar.php'; ?>

    <main class="container app-main app-home">
        <section>
            <?php if ($isConnected): ?>
                <span class="section-kicker">BIENVENUE CHEZ PEN &amp; INC</span>
                <h1>Bonjour <?= $escape($currentUser['user_name'] ?? '') ?> !</h1>
                <p>Ravi de vous retrouver. Votre espace est prêt, installez-vous et profitez de votre visite.</p>
            <?php else: ?>
                <span class="section-kicker">BIENVENUE CHEZ PEN &amp; INC</span>
                <h1>Donnez vie à vos idées.</h1>
                <p>Découvrez Pen &amp; Inc, pour ceux qui aime la qualité</p>
                <div class="home-actions">
                    <a class="button button-primary" href="/register">Créer un compte</a>
                    <a class="home-login" href="/login">Déjà un membre ? Se connecter</a>
                </div>
            <?php endif; ?>
        </section>

        <section class="section products-section">
            <div class="section-heading">
                <div><span class="section-kicker">Recommandations</span>
                    <h2>Nos produits</h2>
                </div>
                <a class="text-link" href="/products/list">Voir plus de produits</a>
            </div>
            <?php if (empty($products)): ?>
                <h1>Aucun produits trouvé</h1>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <article class="product-card">

                            <a href="/products/<?= (int) $product['id'] ?>" class="product-card-link">
                                <div class="product-image">

                                    <img src="<?= $escape($product['image'] ?? '/assets/images/product-placeholder.svg') ?>" alt="<?= $escape($product['nom']) ?>" loading="lazy">
                                </div>

                                <div class="product-info">
                                    <span class="product-card-category"> <?= $escape($product['categorie']) ?> </span>
                                    <h3> <?= $escape($product['nom']) ?> </h3>
                                    <div class="product-price">
                                        <span class="current-price"> <?= number_format($product['prix'], 0, ',', ' ') ?> Ar </span>
                                    </div>
                                </div>

                            </a>

                            <div class="product-card-footer">
                                <a class="product-view-button" href="/products/<?= (int) $product['id'] ?>">
                                    Voir le produit <span aria-hidden="true">→</span>
                                </a>
                            </div>

                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>