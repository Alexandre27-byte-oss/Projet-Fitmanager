<?php /** @var array $session */ ?>
<div class="container py-4" style="max-width: 760px">
  <div class="mb-3">
    <a href="?controller=workout&action=index" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-left"></i> Retour
    </a>
  </div>

  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
      <h5 class="mb-0 fw-semibold"><?= htmlspecialchars($session['name'] ?? $session['title'] ?? 'Séance') ?></h5>
      <?php
        $status = $session['status'] ?? 'planned';
        $badge = match($status) {
          'completed'   => 'success',
          'in_progress' => 'warning',
          default       => 'secondary'
        };
        $label = match($status) {
          'completed'   => 'Terminée',
          'in_progress' => 'En cours',
          default       => 'Planifiée'
        };
      ?>
      <span class="badge bg-<?= $badge ?> fs-6"><?= $label ?></span>
    </div>
    <div class="card-body">
      <div class="row g-3 mb-3">
        <div class="col-sm-6">
          <small class="text-muted d-block">Date</small>
          <strong><?= date('d/m/Y', strtotime($session['session_date'] ?? $session['date'] ?? 'now')) ?></strong>
        </div>
        <div class="col-sm-6">
          <small class="text-muted d-block">Coach</small>
          <strong><?= htmlspecialchars(($session['coach_first'] ?? '') . ' ' . ($session['coach_last'] ?? '')) ?></strong>
        </div>
      </div>
      <?php if (!empty($session['notes'])): ?>
        <div>
          <small class="text-muted d-block mb-1">Notes</small>
          <p class="mb-0"><?= nl2br(htmlspecialchars($session['notes'])) ?></p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!empty($session['exercises'])): ?>
    <h6 class="fw-semibold mb-3">Exercices au programme</h6>
    <div class="row g-3">
      <?php foreach ($session['exercises'] as $i => $ex): ?>
        <div class="col-sm-6">
          <div class="card border-0 bg-light h-100">
            <div class="card-body py-3">
              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-primary rounded-circle" style="width:28px;height:28px;line-height:20px;font-size:.8rem"><?= $i+1 ?></span>
                <span class="fw-semibold"><?= htmlspecialchars($ex['exercise_name'] ?? $ex['name'] ?? '') ?></span>
              </div>
              <small class="text-muted d-block mb-2">
                <span class="badge bg-secondary bg-opacity-25 text-dark"><?= htmlspecialchars($ex['muscle_group'] ?? '') ?></span>
                <?php if (!empty($ex['equipment'])): ?>
                  &nbsp;<span class="badge bg-secondary bg-opacity-25 text-dark"><?= htmlspecialchars($ex['equipment']) ?></span>
                <?php endif; ?>
              </small>
              <div class="d-flex gap-3">
                <div class="text-center">
                  <div class="fw-bold text-primary"><?= $ex['sets'] ?? '—' ?></div>
                  <div class="text-muted" style="font-size:.75rem">séries</div>
                </div>
                <div class="text-center">
                  <div class="fw-bold text-success"><?= $ex['reps'] ?? '—' ?></div>
                  <div class="text-muted" style="font-size:.75rem">reps</div>
                </div>
                <?php if (!empty($ex['weight_kg'])): ?>
                  <div class="text-center">
                    <div class="fw-bold text-warning"><?= $ex['weight_kg'] ?>kg</div>
                    <div class="text-muted" style="font-size:.75rem">poids</div>
                  </div>
                <?php endif; ?>
                <div class="text-center">
                  <div class="fw-bold text-secondary"><?= $ex['rest_seconds'] ?? '60' ?>s</div>
                  <div class="text-muted" style="font-size:.75rem">repos</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="mt-4">
      <a href="?controller=performance&action=create" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> Enregistrer mes performances
      </a>
    </div>
  <?php else: ?>
    <div class="text-center text-muted py-4">
      <i class="bi bi-list-ul fs-2 d-block mb-2 opacity-25"></i>
      Aucun exercice défini pour cette séance.
    </div>
  <?php endif; ?>
</div>