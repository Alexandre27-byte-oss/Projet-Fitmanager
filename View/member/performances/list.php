<?php
/**
 * FitManager — Vue : Liste des performances adhérent
 * Fichier : View/member/performances/list.php
 */
$pageTitle = 'Mes performances';
?>

<div class="row align-items-center mb-4">
    <div class="col">
        <h2 class="h4 fw-bold mb-0">
            <i class="bi bi-graph-up text-success me-2"></i>
            Mes performances
        </h2>
    </div>
    <div class="col-auto">
        <a href="?controller=performance&action=create" class="btn btn-warning btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Nouvelle performance
        </a>
    </div>
</div>

<!-- Filtres par statut -->
<div class="mb-3">
    <div class="btn-group btn-group-sm" role="group">
        <a href="?controller=performance&action=index"
           class="btn btn-outline-secondary <?= $statusFilter === '' ? 'active' : '' ?>">
            Toutes (<?= $totalRows ?>)
        </a>
        <a href="?controller=performance&action=index&status=draft"
           class="btn btn-outline-warning <?= $statusFilter === 'draft' ? 'active' : '' ?>">
            <i class="bi bi-pencil me-1"></i>Brouillons
        </a>
        <a href="?controller=performance&action=index&status=validated"
           class="btn btn-outline-success <?= $statusFilter === 'validated' ? 'active' : '' ?>">
            <i class="bi bi-check-circle me-1"></i>Validées
        </a>
    </div>
</div>

<?php if (empty($performances)): ?>
    <div class="card">
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-bar-chart fs-1 d-block mb-3"></i>
            Aucune performance enregistrée.
            <a href="?controller=performance&action=create">Saisir la première</a>.
        </div>
    </div>
<?php else: ?>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Exercice</th>
                        <th class="d-none d-md-table-cell">Poids</th>
                        <th class="d-none d-md-table-cell">Reps</th>
                        <th class="d-none d-lg-table-cell">Ressenti</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($performances as $perf): ?>
                    <tr>
                        <td class="small"><?= htmlspecialchars($perf['perf_date'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <strong class="small"><?= htmlspecialchars($perf['exercise_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <br>
                            <span class="text-muted" style="font-size:11px">
                                <?= htmlspecialchars($perf['muscle_group'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <td class="d-none d-md-table-cell fw-semibold">
                            <?= htmlspecialchars($perf['weight_kg'], ENT_QUOTES, 'UTF-8') ?> kg
                        </td>
                        <td class="d-none d-md-table-cell">
                            <?= htmlspecialchars($perf['reps_done'], ENT_QUOTES, 'UTF-8') ?> reps
                        </td>
                        <td class="d-none d-lg-table-cell">
                            <?php
                            /* Affichage du ressenti avec des étoiles colorées */
                            $feeling = (int) $perf['feeling'];
                            $feelingLabels = ['', '😫 Très difficile', '😓 Difficile', '😐 Normal', '💪 Facile', '🔥 Très facile'];
                            echo $feelingLabels[$feeling] ?? '';
                            ?>
                        </td>
                        <td>
                            <?php if ($perf['status'] === 'validated'): ?>
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Validée
                                </span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-pencil me-1"></i>Brouillon
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($perf['status'] === 'draft'): ?>
                                <!-- Modifier -->
                                <a href="?controller=performance&action=edit&id=<?= $perf['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <!-- Valider -->
                                <form method="POST" action="?controller=performance&action=validate&id=<?= $perf['id'] ?>"
                                      class="d-inline" onsubmit="return confirm('Valider cette performance ? Elle ne sera plus modifiable.')">
                                    <input type="hidden" name="csrf_token"
                                           value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= $perf['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Valider">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <!-- Supprimer -->
                                <form method="POST" action="?controller=performance&action=delete"
                                      class="d-inline" onsubmit="return confirm('Supprimer cette performance ?')">
                                    <input type="hidden" name="csrf_token"
                                           value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= $perf['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small">
                                    <i class="bi bi-lock"></i> Verrouillée
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1):
    include VIEW_PATH . '/shared/pagination.php';
endif; ?>

<?php endif; ?>
