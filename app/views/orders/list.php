<?php
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$currentPage = (int) ($page ?? 1);
$totalPages = (int) ($totalPages ?? 1);
$listPath = '/orders';
$toolbar = [
    'action' => $listPath,
    'placeholder' => 'N° de commande, client, e-mail, statut…',
    'params' => $params,
    'filters' => [
        [
            'name' => 'status',
            'label' => 'Statut',
            'type' => 'select',
            'options' => array_map(static fn($s) => [$s['id'], $s['libelle']], $statuses),
        ],
        ['name' => 'date_from', 'label' => 'Du', 'type' => 'date'],
        ['name' => 'date_to', 'label' => 'Au', 'type' => 'date'],
    ],
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des commandes</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/list-tools.css">
</head>

<body class="bg-light">
    <?php require __DIR__ . '/../partials/navbar.php'; ?>

    <main class="container app-main mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Commandes
                <?php if ($totalNb > 0) { ?>
                    (<?= $totalNb ?>)
                <?php } ?>
            </h1>
        </div>

        <?php require __DIR__ . '/../partials/list-toolbar.php'; ?>

        <?php if (empty($orders)): ?>
            <?php
            $emptyParams = $params;
            $emptyPath = $listPath;
            $emptyDefault = 'Aucune commande pour le moment.';
            require __DIR__ . '/../partials/list-empty.php';
            ?>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <?= $params->sortHeader($listPath, 'id', 'N°') ?>
                            <?= $params->sortHeader($listPath, 'date', 'Date') ?>
                            <?= $params->sortHeader($listPath, 'client', 'Client') ?>
                            <?= $params->sortHeader($listPath, 'statut', 'Statut') ?>
                            <?= $params->sortHeader($listPath, 'total', 'Total') ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?= (int) $order['id'] ?></td>
                                <td><?= $escape(substr((string) $order['created_at'], 0, 10)) ?></td>
                                <td>
                                    <?= $escape(trim(($order['prenom'] ?? '') . ' ' . ($order['nom'] ?? ''))) ?><br>
                                    <small class="text-muted"><?= $escape($order['email'] ?? '') ?></small>
                                </td>
                                <td><?= $escape($order['statut'] ?? '') ?: '—' ?></td>
                                <td><?= number_format((float) $order['total'], 2, ',', ' ') ?> Ar</td>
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
        $pagerLabel = 'pagination-commandes';
        require __DIR__ . '/../partials/list-pagination.php';
        ?>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="/js/list-search.js" defer></script>
</body>

</html>
