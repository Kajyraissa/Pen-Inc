<?php
/**
 * Barre de recherche + filtres d'une liste.
 * Attend $toolbar = [
 *   'action' => '/products/list',
 *   'placeholder' => 'Rechercher…',
 *   'params' => ListParams,
 *   'filters' => [ ['name' => 'category', 'label' => 'Catégorie', 'type' => 'select', 'options' => [[1, 'Stylos']]],
 *                  ['name' => 'date_from', 'label' => 'Du', 'type' => 'date'] ],
 * ]
 * Formulaire GET : sans JavaScript, le bouton « Rechercher » fonctionne ; avec JavaScript,
 * list-search.js déclenche l'envoi après un court délai de frappe.
 */
$toolbarEscape = static fn($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
/** @var ListParams $toolbarParams */
$toolbarParams = $toolbar['params'];
?>
<form class="list-toolbar" method="get" action="<?= $toolbarEscape($toolbar['action']) ?>" role="search" data-list-form>
    <input type="hidden" name="sort" value="<?= $toolbarEscape($toolbarParams->sort) ?>">
    <input type="hidden" name="dir" value="<?= $toolbarEscape($toolbarParams->dir) ?>">

    <div class="list-toolbar-field list-toolbar-search">
        <label for="list-q">Recherche</label>
        <input id="list-q" type="search" name="q" value="<?= $toolbarEscape($toolbarParams->q) ?>"
            maxlength="<?= ListParams::SEARCH_MAX_LENGTH ?>"
            placeholder="<?= $toolbarEscape($toolbar['placeholder'] ?? 'Rechercher…') ?>"
            autocomplete="off" data-search-input>
    </div>

    <?php foreach ($toolbar['filters'] ?? [] as $filter): ?>
        <?php $current = $toolbarParams->filter($filter['name']); ?>
        <div class="list-toolbar-field">
            <label for="list-<?= $toolbarEscape($filter['name']) ?>"><?= $toolbarEscape($filter['label']) ?></label>
            <?php if ($filter['type'] === 'select'): ?>
                <select id="list-<?= $toolbarEscape($filter['name']) ?>" name="<?= $toolbarEscape($filter['name']) ?>" data-filter-input>
                    <option value="">Tous</option>
                    <?php foreach ($filter['options'] as [$value, $label]): ?>
                        <option value="<?= $toolbarEscape($value) ?>" <?= (string) $current === (string) $value ? 'selected' : '' ?>>
                            <?= $toolbarEscape($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php else: ?>
                <input id="list-<?= $toolbarEscape($filter['name']) ?>" type="date" name="<?= $toolbarEscape($filter['name']) ?>"
                    value="<?= $toolbarEscape($current) ?>" data-filter-input>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <div class="list-toolbar-actions">
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <?php if ($toolbarParams->hasCriteria()): ?>
            <a class="btn btn-outline-secondary" href="<?= $toolbarEscape($toolbarParams->resetUrl($toolbar['action'])) ?>">Réinitialiser</a>
        <?php endif; ?>
    </div>
</form>
