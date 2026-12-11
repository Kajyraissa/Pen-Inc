<?php
/**
 * Pagination qui conserve recherche, tri et filtres dans l'adresse.
 * Attend $pagerParams (ListParams), $pagerPath, $pagerPage, $pagerTotal, $pagerLabel.
 */
$pagerEscape = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<?php if ($pagerTotal > 1): ?>
    <nav aria-label="<?= $pagerEscape($pagerLabel) ?>">
        <ul class="pagination">
            <?php if ($pagerPage > 1): ?>
                <li class="page-item"><a class="page-link" href="<?= $pagerEscape($pagerParams->pageUrl($pagerPath, $pagerPage - 1)) ?>">Précédent</a></li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $pagerTotal; $i++): ?>
                <li class="page-item <?= $i === $pagerPage ? 'active' : '' ?>">
                    <?php if ($i === $pagerPage): ?>
                        <span class="page-link" aria-current="page"><?= $i ?></span>
                    <?php else: ?>
                        <a class="page-link" href="<?= $pagerEscape($pagerParams->pageUrl($pagerPath, $i)) ?>"><?= $i ?></a>
                    <?php endif; ?>
                </li>
            <?php endfor; ?>

            <?php if ($pagerPage < $pagerTotal): ?>
                <li class="page-item"><a class="page-link" href="<?= $pagerEscape($pagerParams->pageUrl($pagerPath, $pagerPage + 1)) ?>">Suivant</a></li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>
