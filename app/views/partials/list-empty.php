<?php
/**
 * Message quand une liste est vide.
 * Attend $emptyParams (ListParams), $emptyPath (chemin de la liste), $emptyDefault (texte si aucun critère).
 */
?>
<?php if ($emptyParams->hasCriteria()): ?>
    <div class="list-empty" role="status">
        <p class="list-empty-title">Aucun résultat ne correspond à votre recherche.</p>
        <p>Vérifiez l'orthographe, essayez d'autres mots-clés ou retirez certains filtres.</p>
        <a class="btn btn-outline-primary" href="<?= htmlspecialchars($emptyParams->resetUrl($emptyPath), ENT_QUOTES, 'UTF-8') ?>">Réinitialiser la recherche et les filtres</a>
    </div>
<?php else: ?>
    <p><?= htmlspecialchars($emptyDefault, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
