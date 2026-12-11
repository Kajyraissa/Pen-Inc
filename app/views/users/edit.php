<?php
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$invalidClass = static function (string $field) use ($errors): string {
    return ($errors[$field] ?? '') !== '' ? ' is-invalid' : '';
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier un client</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/navbar.php'; ?>
    <main class="container app-main py-4">
        <h1 class="mb-4">Modifier un client</h1>

                <?php if (!empty($formError)): ?>
            <div class="alert alert-warning" role="alert"><?= $escape($formError) ?></div>
        <?php endif; ?>

        <form class="app-form" method="post" action="/customers/<?= (int) $customerId ?>/edit" data-form-guard novalidate>
            <?= FormToken::field('customer_edit_' . (int) $customerId) ?>
            <?php foreach (['nom' => 'Nom', 'prenom' => 'Prénom', 'email' => 'Adresse e-mail', 'telephone' => 'Téléphone', 'addresse' => 'Adresse'] as $field => $label): ?>
                <div class="mb-3">
                    <label class="form-label" for="<?= $escape($field) ?>"><?= $escape($label) ?></label>
                    <input
                        class="form-control<?= $invalidClass($field) ?>"
                        id="<?= $escape($field) ?>"
                        name="<?= $escape($field) ?>"
                        value="<?= $escape($values[$field] ?? '') ?>"
                        <?= $field === 'email' ? 'type="email"' : 'type="text"' ?>
                        <?= ['addresse' => 'maxlength="255"', 'email' => 'maxlength="254"', 'nom' => 'maxlength="100"', 'prenom' => 'maxlength="100"'][$field] ?? '' ?>
                    >
                    <div class="invalid-feedback"><?= $escape($errors[$field] ?? '') ?></div>
                </div>
            <?php endforeach; ?>

            <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-outline-secondary" href="/customers/<?= (int) $customerId ?>">Annuler</a>
        </form>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="/js/form-guard.js" defer></script>
</body>
</html>
