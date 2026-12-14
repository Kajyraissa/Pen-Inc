<?php
$escape = static fn($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$formTitle = 'Modifier le produit';
$formAction = '/products/' . (int) $productId . '/edit';
$formTokenName = 'product_edit_' . (int) $productId;
$submitLabel = 'Enregistrer les modifications';
$cancelUrl = '/products/' . (int) $productId;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($formTitle) ?> | Pen &amp; Inc</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/navbar.php'; ?>
    <main class="container app-main py-4">
        <h1 class="mb-4"><?= $escape($formTitle) ?></h1>
        <?php require __DIR__ . '/form.php'; ?>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
