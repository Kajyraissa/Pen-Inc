<?php
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$currentPage = (int) ($page ?? 1);
$totalPages = (int) ($totalPages ?? 1);
$listPath = '/customers';
$toolbar = [
    'action' => $listPath,
    'placeholder' => 'Nom, prénom, e-mail, téléphone, adresse…',
    'params' => $params,
    'filters' => [],
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des clients</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/list-tools.css">
</head>

<body class="bg-light">
    <?php require __DIR__ . '/../partials/navbar.php'; ?>

    <main class="container app-main mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Liste des clients
                <?php if ($totalNb > 0) { ?>
                    (<?= $totalNb ?>)
                <?php } ?>
            </h1>
            <?php if (Auth::hasRole([2, 3])): ?>
                <a class="btn btn-primary" href="/customers/new">Ajouter un client</a>
            <?php endif; ?>
        </div>

        <?php require __DIR__ . '/../partials/list-toolbar.php'; ?>

        <?php if (empty($customers)): ?>
            <?php
            $emptyParams = $params;
            $emptyPath = $listPath;
            $emptyDefault = 'Aucun client pour le moment.';
            require __DIR__ . '/../partials/list-empty.php';
            ?>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <?= $params->sortHeader($listPath, 'nom', 'Nom') ?>
                            <?= $params->sortHeader($listPath, 'prenom', 'Prénom') ?>
                            <?= $params->sortHeader($listPath, 'email', 'Adresse e-mail') ?>
                            <?= $params->sortHeader($listPath, 'telephone', 'Téléphone') ?>
                            <?= $params->sortHeader($listPath, 'addresse', 'Adresse') ?>
                            <?php if (Auth::hasRole([2, 3])): ?>
                                <th scope="col">Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?= $escape($customer['nom'] ?? '') ?></td>
                                <td><?= $escape($customer['prenom'] ?? '') ?></td>
                                <td><?= $escape($customer['email'] ?? '') ?></td>
                                <td><?= $escape($customer['telephone'] ?? '') ?: '—' ?></td>
                                <td><?= $escape($customer['addresse'] ?? '') ?: '—' ?></td>
                                <?php if (Auth::hasRole([2, 3])): ?>
                                    <td>
                                        <a href="/customers/<?= (int) $customer['id'] ?>/edit">Modifier</a>
                                        <a class="text-danger" href="/customers/<?= (int) $customer['id'] ?>/delete">Supprimer</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>


        <?php
        $pagerParams = $params;
        $pagerPath = $listPath;
        $pagerPage = $currentPage;
        $pagerTotal = $totalPages;
        $pagerLabel = 'pagination-client';
        require __DIR__ . '/../partials/list-pagination.php';
        ?>

    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="/js/list-search.js" defer></script>
</body>

</html>