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
  <title>Liste des clients</title>
  <link rel="stylesheet" href="/flight-mvc-validation-skeleton/public/css/bootstrap.min.css">
</head>
<body class="bg-light">
<h1>Liste des clients</h1>
<?php if (Auth::hasRole([2, 3])): ?>
    <p><a class="btn btn-primary" href="/customers/new">Ajouter un client</a></p>
<?php endif; ?>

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
    <nav aria-label="Pagination des clients">
        <ul class="pagination">
            <?php if ($currentPage > 1): ?>
                <li>
                    <a href="/customers?page=<?= $currentPage - 1 ?>">Précédent</a>
                </li>
            <?php endif; ?>

            <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?>
                <li>
                    <?php if ($pageNumber === $currentPage): ?>
                        <span aria-current="page"><?= $pageNumber ?></span>
                    <?php else: ?>
                        <a href="/customers?page=<?= $pageNumber ?>"><?= $pageNumber ?></a>
                    <?php endif; ?>
                </li>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <li>
                    <a href="/customers?page=<?= $currentPage + 1 ?>">Suivant</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>
</body>
</html>