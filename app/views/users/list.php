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
            <h1 class="h3 mb-0">Liste des clients
                <?php if ($totalNb > 0) { ?>
                    (<?= $totalNb ?>)
                <?php } ?>
            </h1>
            <?php if (Auth::hasRole([2, 3])): ?>
                <a class="btn btn-primary" href="/customers/new">Ajouter un client</a>
            <?php endif; ?>
        </div>

        <?php if (empty($customers)): ?>
            <p>Aucun client pour le moment.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Prénom</th>
                            <th scope="col">Adresse e-mail</th>
                            <th scope="col">Téléphone</th>
                            <th scope="col">Adresse</th>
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


        <?php if ($totalPages > 1): ?>
            <nav aria-label="pagination-client">
                <ul class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <li class="page-item"><a class="page-link" href="/customers?page=<?= $currentPage - 1 ?>">Précédent</a></li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                            <?php if ($i === $currentPage): ?>
                                <span class="page-link" aria-current="page"><?= $i ?></span>
                            <?php else: ?>
                                <a class="page-link" href="/customers?page=<?= $i ?>"><?= $i ?></a>
                            <?php endif; ?>
                        </li>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <li class="page-item"><a class="page-link" href="/customers?page=<?= $currentPage + 1 ?>">Suivant</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>

    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>