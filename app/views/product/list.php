<?php
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$currentPage = (int) ($page ?? 1);
$totalPages = (int) ($totalPages ?? 1);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des clients</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="bg-light">
    <?php require __DIR__ . '/../partials/navbar.php'; ?>

    <main class="container app-main mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Vitrine de produits
                <?php if ($totalNb > 0) { ?>
                    (<?= $totalNb ?>)
                <?php } ?>
            </h1>
            <?php if (Auth::hasRole([2, 3])): ?>
                <a class="btn btn-primary" href="/products/new">Ajouter un client</a>
            <?php endif; ?>
        </div>

        <?php if (empty($products)): ?>
            <p>Aucun produit pour le moment.</p>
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


        <?php if ($totalPages > 1): ?>
            <nav aria-label="pagination-client">
                <ul class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <li class="page-item"><a class="page-link" href="/products/list?page=<?= $currentPage - 1 ?>">Précédent</a></li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                            <?php if ($i === $currentPage): ?>
                                <span class="page-link" aria-current="page"><?= $i ?></span>
                            <?php else: ?>
                                <a class="page-link" href="/products/list?page=<?= $i ?>"><?= $i ?></a>
                            <?php endif; ?>
                        </li>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <li class="page-item"><a class="page-link" href="/products/list?page=<?= $currentPage + 1 ?>">Suivant</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>

    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>