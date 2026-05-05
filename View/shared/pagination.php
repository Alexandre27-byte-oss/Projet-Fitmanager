<?php
/**
 * FitManager — Composant : Pagination Bootstrap 5
 * Fichier : View/shared/pagination.php
 * Variables requises : $currentPage (int), $totalPages (int)
 * Variables optionnelles : $statusFilter (string) — conserve le filtre dans l'URL
 *
 * Usage : include VIEW_PATH . '/shared/pagination.php';
 */

/* Construction des paramètres GET à conserver dans les liens */
$queryParams = $_GET;
unset($queryParams['page']); // On réinjecte page manuellement dans chaque lien
$baseQuery   = http_build_query($queryParams);

/**
 * Génère l'URL d'une page spécifique
 */
function pageUrl(int $page, string $baseQuery): string
{
    $sep = $baseQuery ? '&' : '?';
    return '?' . $baseQuery . $sep . 'page=' . $page;
}
?>

<nav aria-label="Pagination" class="mt-4">
    <ul class="pagination pagination-sm justify-content-center flex-wrap">

        <!-- Précédent -->
        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= pageUrl($currentPage - 1, $baseQuery) ?>" aria-label="Précédent">
                <span aria-hidden="true">&laquo;</span>
            </a>
        </li>

        <?php
        /* Affiche au maximum 5 numéros de pages centrés sur la page courante */
        $start = max(1, $currentPage - 2);
        $end   = min($totalPages, $currentPage + 2);

        /* Affiche "..." au début si nécessaire */
        if ($start > 1): ?>
            <li class="page-item">
                <a class="page-link" href="<?= pageUrl(1, $baseQuery) ?>">1</a>
            </li>
            <?php if ($start > 2): ?>
                <li class="page-item disabled"><span class="page-link">…</span></li>
            <?php endif; ?>
        <?php endif; ?>

        <?php for ($i = $start; $i <= $end; $i++): ?>
            <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                <a class="page-link" href="<?= pageUrl($i, $baseQuery) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <?php
        /* Affiche "..." à la fin si nécessaire */
        if ($end < $totalPages): ?>
            <?php if ($end < $totalPages - 1): ?>
                <li class="page-item disabled"><span class="page-link">…</span></li>
            <?php endif; ?>
            <li class="page-item">
                <a class="page-link" href="<?= pageUrl($totalPages, $baseQuery) ?>"><?= $totalPages ?></a>
            </li>
        <?php endif; ?>

        <!-- Suivant -->
        <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= pageUrl($currentPage + 1, $baseQuery) ?>" aria-label="Suivant">
                <span aria-hidden="true">&raquo;</span>
            </a>
        </li>

    </ul>

    <!-- Indication textuelle (page X / Y) -->
    <p class="text-center text-muted small mt-1">
        Page <?= $currentPage ?> sur <?= $totalPages ?>
    </p>
</nav>
