<?php
$escape = static fn($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$invalidClass = static fn(string $field): string => ($errors[$field] ?? '') !== '' ? ' is-invalid' : '';
?>
<?php if (!empty($formError)): ?>
    <div class="alert alert-warning" role="alert"><?= $escape($formError) ?></div>
<?php endif; ?>

<?php if (empty($categories)): ?>
    <div class="alert alert-warning" role="alert">Aucune catégorie n’est disponible. Le produit ne peut pas être enregistré.</div>
<?php endif; ?>

<form class="app-form" method="post" action="<?= $escape($formAction) ?>" novalidate>
    <?= FormToken::field($formTokenName) ?>

    <div class="mb-3">
        <label class="form-label" for="nom">Nom du produit</label>
        <input class="form-control<?= $invalidClass('nom') ?>" id="nom" name="nom" type="text"
            value="<?= $escape($values['nom'] ?? '') ?>" maxlength="150" required>
        <div class="invalid-feedback"><?= $escape($errors['nom'] ?? '') ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="description">Description</label>
        <textarea class="form-control<?= $invalidClass('description') ?>" id="description" name="description"
            rows="4" maxlength="2000"><?= $escape($values['description'] ?? '') ?></textarea>
        <div class="invalid-feedback"><?= $escape($errors['description'] ?? '') ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="prix">Prix (Ar)</label>
        <input class="form-control<?= $invalidClass('prix') ?>" id="prix" name="prix" type="number"
            value="<?= $escape($values['prix'] ?? '') ?>" min="0.01" max="99999999.99" step="0.01" required>
        <div class="invalid-feedback"><?= $escape($errors['prix'] ?? '') ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="stock">Stock</label>
        <input class="form-control<?= $invalidClass('stock') ?>" id="stock" name="stock" type="number"
            value="<?= $escape($values['stock'] ?? '') ?>" min="1" step="1" required>
        <div class="invalid-feedback"><?= $escape($errors['stock'] ?? '') ?></div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="id_category">Catégorie</label>
        <select class="form-select<?= $invalidClass('id_category') ?>" id="id_category" name="id_category" required>
            <option value="">Choisir une catégorie</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>"
                    <?= (string) ($values['id_category'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                    <?= $escape($category['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="invalid-feedback"><?= $escape($errors['id_category'] ?? '') ?></div>
    </div>

    <button class="btn btn-primary" type="submit" <?= empty($categories) ? 'disabled' : '' ?>>
        <?= $escape($submitLabel) ?>
    </button>
    <a class="btn btn-outline-secondary" href="<?= $escape($cancelUrl) ?>">Annuler</a>
</form>
