<?php
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$currentPage = $page ?? 1;
?>

<h1>Liste des clients</h1>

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
                    <a href="/customers?page=<?= $page - 1 ?>">Précédent</a>
                </li>
            <?php endif; ?>

            <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                <li>
                    <?php if ($page === $page): ?>
                        <span aria-current="page"><?= $page ?></span>
                    <?php else: ?>
                        <a href="/customers?page=<?= $page ?>"><?= $page ?></a>
                    <?php endif; ?>
                </li>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <li>
                    <a href="/customers?page=<?= $page + 1 ?>">Suivant</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>