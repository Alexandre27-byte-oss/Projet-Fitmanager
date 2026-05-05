<?php
/**
 * FitManager — Vue : Tableau de bord Coach
 * Fichier : View/coach/dashboard.php
 * Variables : $members, $stats, $exercisesWithData, $chartDataJson,
 *             $selectedMemberId, $selectedExerciseId
 */
$pageTitle = 'Tableau de bord coach';
$loadCharts = true;  // Déclenche le chargement de charts.js dans le footer
?>

<!-- ===== EN-TÊTE ===== -->
<div class="row align-items-center mb-4">
    <div class="col">
        <h2 class="h4 fw-bold mb-0">
            <i class="bi bi-speedometer2 text-warning me-2"></i>
            Tableau de bord
        </h2>
        <p class="text-muted small mb-0">Bonjour, <?= htmlspecialchars($_SESSION['user_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
    </div>
    <div class="col-auto">
        <a href="?controller=member&action=create" class="btn btn-warning btn-sm">
            <i class="bi bi-person-plus me-1"></i>Nouvel adhérent
        </a>
    </div>
</div>

<!-- ===== CARTES STATISTIQUES ===== -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 bg-warning bg-opacity-10 h-100">
            <div class="card-body text-center py-3">
                <div class="fs-2 fw-bold text-warning"><?= $stats['total_members'] ?></div>
                <div class="small text-muted">Adhérents</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 bg-info bg-opacity-10 h-100">
            <div class="card-body text-center py-3">
                <div class="fs-2 fw-bold text-info"><?= $stats['sessions_this_month'] ?></div>
                <div class="small text-muted">Séances ce mois</div>
            </div>
        </div>
    </div>
</div>

<!-- ===== GRAPHIQUES PROGRESSION ===== -->
<?php if (!empty($members)): ?>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-graph-up-arrow text-success me-2"></i>
            Analyse de progression
        </h5>
    </div>
    <div class="card-body">

        <!-- Sélecteurs adhérent + exercice -->
        <form method="GET" class="row g-2 mb-4" id="chartFilterForm">
            <input type="hidden" name="controller" value="dashboard">
            <input type="hidden" name="action"     value="coach">

            <div class="col-12 col-md-5">
                <label class="form-label small fw-semibold">Adhérent</label>
                <select name="member_id" class="form-select form-select-sm"
                        onchange="this.form.submit()">
                    <?php foreach ($members as $m): ?>
                        <option value="<?= $m['id'] ?>"
                            <?= $m['id'] == $selectedMemberId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['first_name'] . ' ' . $m['last_name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-5">
                <label class="form-label small fw-semibold">Exercice</label>
                <select name="exercise_id" class="form-select form-select-sm"
                        onchange="this.form.submit()">
                    <?php if (empty($exercisesWithData)): ?>
                        <option value="">Aucune donnée disponible</option>
                    <?php else: ?>
                        <?php foreach ($exercisesWithData as $ex): ?>
                            <option value="<?= $ex['exercise_id'] ?>"
                                <?= $ex['exercise_id'] == $selectedExerciseId ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ex['exercise_name'], ENT_QUOTES, 'UTF-8') ?>
                                (<?= htmlspecialchars($ex['muscle_group'], ENT_QUOTES, 'UTF-8') ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

        </form>

        <?php if (!empty($exercisesWithData)): ?>
        <!-- Graphiques Chart.js (2 colonnes) -->
        <div class="row g-3">
            <!-- Courbe : évolution du poids soulevé -->
            <div class="col-12 col-lg-6">
                <div class="p-3 border rounded bg-white">
                    <h6 class="text-muted small mb-2">Évolution du poids soulevé (kg)</h6>
                    <canvas id="chartWeight" height="200"></canvas>
                </div>
            </div>
            <!-- Barres : progression des répétitions -->
            <div class="col-12 col-lg-6">
                <div class="p-3 border rounded bg-white">
                    <h6 class="text-muted small mb-2">Progression des répétitions</h6>
                    <canvas id="chartReps" height="200"></canvas>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-1"></i>
            Cet adhérent n'a pas encore de performances validées à afficher.
        </div>
        <?php endif; ?>

    </div>
</div>
<?php endif; ?>

<!-- ===== LISTE ADHÉRENTS ===== -->
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-people me-2"></i>Mes adhérents
        </h5>
        <a href="?controller=member&action=index" class="btn btn-outline-secondary btn-sm">
            Voir tous <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($members)): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-people fs-3 d-block mb-2"></i>
                Aucun adhérent. <a href="?controller=member&action=create">Créez le premier</a>.
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Adhérent</th>
                        <th class="d-none d-md-table-cell">Email</th>
                        <th class="d-none d-lg-table-cell">Objectif</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($members as $member): ?>
                    <tr>
                        <td>
                            <?php if ($member['photo']): ?>
                                <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($member['photo'], ENT_QUOTES, 'UTF-8') ?>"
                                     class="rounded-circle me-2" width="32" height="32"
                                     style="object-fit:cover" alt="">
                            <?php else: ?>
                                <span class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-2"
                                      style="width:32px;height:32px;font-size:14px">
                                    <?= strtoupper(substr($member['first_name'], 0, 1)) ?>
                                </span>
                            <?php endif; ?>
                            <strong><?= htmlspecialchars($member['first_name'] . ' ' . $member['last_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                        </td>
                        <td class="d-none d-md-table-cell text-muted small">
                            <?= htmlspecialchars($member['email'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td class="d-none d-lg-table-cell text-muted small">
                            <?= htmlspecialchars(mb_strimwidth($member['objective'] ?? 'Non défini', 0, 60, '…'), ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td class="text-end">
                            <a href="?controller=member&action=show&id=<?= $member['id'] ?>"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="?controller=member&action=edit&id=<?= $member['id'] ?>"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Données pour Chart.js (injectées en JSON depuis le contrôleur) -->
<script>
    /* Transmission sécurisée des données PHP vers JavaScript */
    const CHART_DATA = <?= $chartDataJson ?>;
</script>
