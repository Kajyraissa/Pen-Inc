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
    <title>Ajouter un client</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/navbar.php'; ?>
    <main class="container app-main py-4">
        <h1 class="mb-4">Ajouter un client</h1>

                <?php if (!empty($formError)): ?>
            <div class="alert alert-warning" role="alert"><?= $escape($formError) ?></div>
        <?php endif; ?>

        <form class="app-form" method="post" action="/customers" data-form-guard novalidate>
            <?= FormToken::field('customer_create') ?>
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

            <div class="mb-3">
                <label class="form-label" for="password">Mot de passe du compte</label>
                <input
                    class="form-control<?= $invalidClass('password') ?>"
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                >
                <div class="invalid-feedback"><?= $escape($errors['password'] ?? '') ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="confirm_password">Confirmer le mot de passe</label>
                <input
                    class="form-control<?= $invalidClass('confirm_password') ?>"
                    id="confirm_password"
                    name="confirm_password"
                    type="password"
                    autocomplete="new-password"
                >
                <div class="invalid-feedback"><?= $escape($errors['confirm_password'] ?? '') ?></div>
            </div>

            <button class="btn btn-primary" type="submit">Créer le client</button>
            <a class="btn btn-outline-secondary" href="/customers">Annuler</a>
        </form>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="/js/form-guard.js" defer></script>
</body>
</html>
