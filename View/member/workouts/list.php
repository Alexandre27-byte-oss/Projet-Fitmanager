<?php /** @var array $sessions @var int $totalPages @var int $currentPage */ ?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0"><i class="bi bi-activity text-primary"></i> Mes séances</h1>
  </div>

  <?php if (empty($sessions)): ?>
    <div class="text-center text-muted py-5">
      <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-25"></i>
      Aucune séance programmée pour l'instant.
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($sessions as $s): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="card-title mb-0 fw-semibold"><?= htmlspecialchars($s['name'] ?? $s['title'] ?? 'Séance') ?></h6>
                <?php
                  $status = $s['status'] ?? 'planned';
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
                <span class="badge bg-<?= $badge ?>"><?= $label ?></span>
              </div>
              <p class="text-muted small mb-2">
                <i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($s['session_date'] ?? $s['date'] ?? 'now')) ?>
                &nbsp;·&nbsp;
                <i class="bi bi-list-ul"></i> <?= (int)($s['exercise_count'] ?? 0) ?> exercice<?= ($s['exercise_count'] ?? 0) > 1 ? 's' : '' ?>
              </p>
              <?php if (!empty($s['notes'])): ?>
                <p class="small text-muted mb-0"><?= nl2br(htmlspecialchars(substr($s['notes'], 0, 80))) ?>…</p>
              <?php endif; ?>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
              <a href="?controller=workout&action=show&id=<?= $s['id'] ?>"
                 class="btn btn-sm btn-outline-primary w-100">
                <i class="bi bi-eye"></i> Voir le détail
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if ($totalPages > 1): include ROOT_PATH . '/View/shared/pagination.php'; endif; ?>
  <?php endif; ?>
</div>