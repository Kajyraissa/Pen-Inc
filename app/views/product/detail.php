<?php
$escape = static fn($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$price = number_format((float) $product['prix'], 2, ',', ' ');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($product['nom']) ?> | Pen &amp; Inc</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/navbar.php'; ?>
    <main class="container app-main py-4">
        <article class="card shadow-sm border-0 mx-auto" style="max-width: 900px;">
            <div class="row g-0">
                <div class="col-md-5 d-flex align-items-center justify-content-center p-4" style="background: var(--peach);">
                    <img class="img-fluid" src="/assets/images/product-placeholder.svg"
                        alt="<?= $escape($product['nom']) ?>" style="max-height: 320px;">
                </div>
                <div class="col-md-7">
                    <div class="card-body p-4 p-lg-5">
                        <p class="text-uppercase text-muted small mb-2"><?= $escape($product['categorie']) ?></p>
                        <h1 class="h2 mb-3"><?= $escape($product['nom']) ?></h1>
                        <p class="fs-4 fw-bold text-primary"><?= $price ?> Ar</p>

                        <h2 class="h5 mt-4">Description</h2>
                        <p><?= $product['description'] !== null && trim($product['description']) !== ''
                            ? nl2br($escape($product['description']))
                            : 'Aucune description disponible.' ?></p>

                        <p class="mb-4">
                            <strong>Stock :</strong>
                            <?= (int) $product['stock'] ?> unité<?= (int) $product['stock'] === 1 ? '' : 's' ?> disponible<?= (int) $product['stock'] === 1 ? '' : 's' ?>
                        </p>

                        <?php if (Auth::hasRole([2, 3])): ?>
                            <a class="btn btn-primary" href="/products/<?= (int) $product['id'] ?>/edit">Modifier le produit</a>
                        <?php endif; ?>
                        <a class="btn btn-outline-secondary" href="/products/list">Retour aux produits</a>
                    </div>
                </div>
            </div>
        </article>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>