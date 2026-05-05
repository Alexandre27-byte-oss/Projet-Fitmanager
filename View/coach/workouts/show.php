<?php /* View/coach/workouts/show.php */ $pageTitle = $session['name']; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 fw-bold mb-0"><i class="bi bi-calendar3 text-warning me-2"></i><?= htmlspecialchars($session['name'], ENT_QUOTES, 'UTF-8') ?></h2>
    <div class="d-flex gap-2">
        <a href="?controller=workout&action=edit&id=<?= $session['id'] ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil me-1"></i>Modifier</a>
        <a href="?controller=workout&action=index" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-12 col-md-4">
        <div class="card shadow-sm"><div class="card-body">
            <h6 class="fw-semibold text-muted mb-3">Informations</h6>
            <dl class="row mb-0">
                <dt class="col-5 text-muted small">Date</dt><dd class="col-7"><?= htmlspecialchars($session['session_date'], ENT_QUOTES, 'UTF-8') ?></dd>
                <dt class="col-5 text-muted small">Coach</dt><dd class="col-7"><?= htmlspecialchars($session['coach_first'].' '.$session['coach_last'], ENT_QUOTES, 'UTF-8') ?></dd>
                <?php if ($session['notes']): ?>
                <dt class="col-5 text-muted small">Notes</dt><dd class="col-7 small"><?= htmlspecialchars($session['notes'], ENT_QUOTES, 'UTF-8') ?></dd>
                <?php endif; ?>
            </dl>
        </div></div>
    </div>
    <div class="col-12 col-md-8">
        <div class="card shadow-sm"><div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>Exercice</th><th>Muscle</th><th>Séries</th><th>Reps</th><th>Repos</th></tr></thead>
                <tbody>
                <?php foreach ($session['exercises'] as $ex): ?>
                <tr>
                    <td class="text-muted"><?= $ex['display_order'] ?></td>
                    <td><strong><?= htmlspecialchars($ex['exercise_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td class="small text-muted"><?= htmlspecialchars($ex['muscle_group'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $ex['sets'] ?></td>
                    <td><?= $ex['reps'] ?></td>
                    <td><?= $ex['rest_seconds'] ?>s</td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div></div>
    </div>
</div>
