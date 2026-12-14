<?php
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$currentPage = (int) ($page ?? 1);
$totalPages = (int) ($totalPages ?? 1);
$listPath = '/products/list';
$toolbar = [
    'action' => $listPath,
    'placeholder' => 'Nom, description ou catégorie…',
    'params' => $params,
    'filters' => [
        [
            'name' => 'category',
            'label' => 'Catégorie',
            'type' => 'select',
            'options' => array_map(static fn($c) => [$c['id'], $c['libelle']], $categoryList ?? []),
        ],
    ],
];
$sortLinks = [
    'nom' => 'Nom',
    'prix' => 'Prix',
    'stock' => 'Stock',
    'categorie' => 'Catégorie',
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos produits</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/list-tools.css">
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
                <a class="btn btn-primary" href="/products/new">Ajouter un produit</a>
            <?php endif; ?>
        </div>

        <?php require __DIR__ . '/../partials/list-toolbar.php'; ?>

        <?php if (empty($products)): ?>
            <?php
            $emptyParams = $params;
            $emptyPath = $listPath;
            $emptyDefault = 'Aucun produit pour le moment.';
            require __DIR__ . '/../partials/list-empty.php';
            ?>
        <?php else: ?>

            <p class="list-results-count" aria-label="Tri des produits">
                Trier par :
                <?php foreach ($sortLinks as $column => $label): ?>
                    <?php
                    $isActive = $params->sort === $column;
                    $nextDir = ($isActive && $params->dir === 'asc') ? 'desc' : 'asc';
                    ?>
                    <a class="sort-link<?= $isActive ? ' is-active' : '' ?>"
                        href="<?= $escape($params->url($listPath, ['sort' => $column, 'dir' => $nextDir, 'page' => 1])) ?>"
                        <?= $isActive ? 'aria-current="true"' : '' ?>>
                        <?= $escape($label) ?><?= $isActive ? ($params->dir === 'asc' ? ' ▲' : ' ▼') : '' ?></a>
                    <?= $label !== end($sortLinks) ? '·' : '' ?>
                <?php endforeach; ?>
            </p>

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


        <?php
        $pagerParams = $params;
        $pagerPath = $listPath;
        $pagerPage = $currentPage;
        $pagerTotal = $totalPages;
        $pagerLabel = 'pagination-produits';
        require __DIR__ . '/../partials/list-pagination.php';
        ?>

    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="/js/list-search.js" defer></script>
</body>

</html>