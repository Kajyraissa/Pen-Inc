<h1>Clients</h1>

<?php if (empty($customers)): ?>
    <p>Aucun client pour le moment.</p>
<?php else: ?>
    <ul>
        <?php foreach ($customers as $customer): ?>
            <li>
                <?= htmlspecialchars($customer['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>