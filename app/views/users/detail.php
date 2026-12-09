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
    <title>Détail du client</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
    <main class="container py-4">
        <h1 class="mb-4">Détail du client</h1>
        <div class="row">

            <strong class="col-sm-3">Nom</strong>
            <p class="col-sm-9"><?= $escape($customer['nom']) ?></p>

            <strong class="col-sm-3">Prénom</strong>
            <p class="col-sm-9"><?= $escape($customer['prenom']) ?></p>

            <strong class="col-sm-3">Adresse e-mail</strong>
            <p class="col-sm-9"><?= $escape($customer['email']) ?></p>

            <strong class="col-sm-3">Téléphone</strong>
            <p class="col-sm-9"><?= $escape($customer['telephone']) ?: '—' ?></p>

            <strong class="col-sm-3">Adresse</strong>
            <p class="col-sm-9"><?= $escape($customer['addresse']) ?: '—' ?></p>
        </div>
        <?php if (Auth::hasRole([2, 3])): ?>
            <a class="btn btn-primary" href="/customers/<?= (int) $customer['id'] ?>/edit">Modifier le client</a>
            <a class="btn btn-outline-danger" href="/customers/<?= (int) $customer['id'] ?>/delete">Supprimer le client</a>
        <?php endif; ?>
        <a class="btn btn-outline-primary" href="/customers">Retour à la liste des clients</a>
    </main>
</body>
</html>