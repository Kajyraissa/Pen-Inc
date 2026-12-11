<?php
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirmer la suppression</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/navbar.php'; ?>
    <main class="container app-main py-4">
        <h1 class="mb-4">Confirmer la suppression</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $escape($error) ?></div>
        <?php else: ?>
            <p>Voulez-vous vraiment supprimer le client
                <strong><?= $escape(($customer['prenom'] ?? '') . ' ' . ($customer['nom'] ?? '')) ?></strong> ?
            </p>
            <p>Cette action supprimera également son compte utilisateur.</p>
            <form method="post" action="/customers/<?= (int) $customer['id'] ?>/delete">
                <input type="hidden" name="token" value="<?= $escape($token) ?>">
                <button class="btn btn-danger" type="submit">Confirmer la suppression</button>
            </form>
        <?php endif; ?>

        <a class="btn btn-outline-secondary mt-3" href="/customers/<?= (int) $customer['id'] ?>">Annuler</a>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
