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
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <?php require __DIR__ . '/../partials/navbar.php'; ?>
    <main class="container app-main py-4">

        <div class="container py-4">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h1 class="h4 mb-0">Détail du client</h1>
                </div>

                <div class="card-body p-4">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted d-block mb-1">Nom</small>
                                <strong><?= $escape($customer['nom']) ?></strong>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted d-block mb-1">Prénom</small>
                                <strong><?= $escape($customer['prenom']) ?></strong>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted d-block mb-1">Adresse e-mail</small>
                                <strong><?= $escape($customer['email']) ?></strong>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted d-block mb-1">Téléphone</small>
                                <strong><?= $escape($customer['telephone']) ?: '—' ?></strong>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="border rounded p-3">
                                <small class="text-muted d-block mb-1">Adresse</small>
                                <strong><?= $escape($customer['addresse']) ?: '—' ?></strong>
                            </div>
                        </div>

                        <?php if (Auth::hasRole([2, 3])): ?>
                            <a class="btn btn-primary" href="/customers/<?= (int) $customer['id'] ?>/edit">Modifier le client</a>
                            <a class="btn btn-outline-danger" href="/customers/<?= (int) $customer['id'] ?>/delete">Supprimer le client</a>
                        <?php endif; ?>
                        <a class="btn btn-outline-primary" href="/customers">Retour à la liste des clients</a>
                    
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>