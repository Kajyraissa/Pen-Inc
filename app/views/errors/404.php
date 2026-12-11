<?php
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$title = $title ?? 'Page introuvable';
$message = $message ?? 'La page que vous recherchez est introuvable.';
$backUrl = $backUrl ?? '/';
$backLabel = $backLabel ?? 'Retour à l’accueil';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($title) ?> | Pen &amp; Inc</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/navbar.php'; ?>
    <main class="container app-main app-error text-center py-5">
        <section class="text-center" aria-labelledby="error-title">
            <p class="display-1 fw-bold text-primary">404</p>
            <h1 id="error-title" class="h2 mb-3"><?= $escape($title) ?></h1>
            <p class="lead text-muted mb-4"><?= $escape($message) ?></p>
            <a class="btn btn-primary" href="<?= $escape($backUrl) ?>">
                <?= $escape($backLabel) ?>
            </a>
        </section>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>