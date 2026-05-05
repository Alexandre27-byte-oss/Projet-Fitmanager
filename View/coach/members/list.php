<?php
/**
 * FitManager — Vue : Liste des adhérents (coach)
 * Fichier : View/coach/members/list.php
 */
$pageTitle = 'Mes adhérents';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 fw-bold mb-0"><i class="bi bi-people text-warning me-2"></i>Mes adhérents</h2>
    <a href="?controller=member&action=create" class="btn btn-warning btn-sm">
        <i class="bi bi-person-plus me-1"></i>Nouvel adhérent
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($members)): ?>
            <div class="p-5 text-center text-muted">
                <i class="bi bi-people fs-1 d-block mb-3"></i>
                Aucun adhérent. <a href="?controller=member&action=create">Créer le premier</a>.
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Adhérent</th>
                        <th class="d-none d-md-table-cell">Email</th>
                        <th class="d-none d-lg-table-cell">Date naissance</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($members as $m): ?>
                <tr>
                    <td>
                        <span class="fw-semibold"><?= htmlspecialchars($m['first_name'].' '.$m['last_name'], ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                    <td class="d-none d-md-table-cell text-muted small"><?= htmlspecialchars($m['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="d-none d-lg-table-cell text-muted small"><?= $m['birth_date'] ? htmlspecialchars($m['birth_date'], ENT_QUOTES, 'UTF-8') : '—' ?></td>
                    <td class="text-end">
                        <a href="?controller=member&action=show&id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="?controller=member&action=edit&id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($totalPages > 1): include VIEW_PATH . '/shared/pagination.php'; endif; ?>
        <?php endif; ?>
    </div>
</div>
