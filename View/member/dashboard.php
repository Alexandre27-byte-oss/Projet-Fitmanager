<?php
/** @var array $upcomingSessions @var array $exercisesWithData @var string $chartDataJson @var int $draftCount @var int $validatedCount */
$chartData = json_decode($chartDataJson, true);
$prenom = htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]);
?>
<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 mb-1">👋 Bonjour, <?= $prenom ?> !</h1>
      <p class="text-muted mb-0">Voici un résumé de votre activité</p>
    </div>
    <a href="?controller=performance&action=create" class="btn btn-primary">
      <i class="bi bi-plus-lg"></i> Saisir une performance
    </a>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
      <div class="card border-0 bg-primary text-white h-100">
        <div class="card-body text-center">
          <div class="display-5 fw-bold"><?= count($upcomingSessions) ?></div>
          <div class="small mt-1">Séances à venir</div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-md-3">
      <div class="card border-0 bg-success text-white h-100">
        <div class="card-body text-center">
          <div class="display-5 fw-bold"><?= $validatedCount ?></div>
          <div class="small mt-1">Performances validées</div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-md-3">
      <div class="card border-0 bg-warning text-dark h-100">
        <div class="card-body text-center">
          <div class="display-5 fw-bold"><?= $draftCount ?></div>
          <div class="small mt-1">En attente validation</div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-md-3">
      <div class="card border-0 bg-info text-white h-100">
        <div class="card-body text-center">
          <div class="display-5 fw-bold"><?= count($exercisesWithData) ?></div>
          <div class="small mt-1">Exercices suivis</div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white border-0 pb-0">
          <h5 class="card-title mb-0"><i class="bi bi-graph-up text-primary"></i> Ma progression</h5>
        </div>
        <div class="card-body">
          <?php if (!empty($chartData['labels'])): ?>
            <canvas id="chartMemberProgress" height="200"
                    data-labels='<?= htmlspecialchars(json_encode($chartData["labels"]), ENT_QUOTES) ?>'
                    data-values='<?= htmlspecialchars(json_encode($chartData["weights"]), ENT_QUOTES) ?>'
                    data-label='Poids (kg)'></canvas>
          <?php else: ?>
            <div class="text-center text-muted py-5">
              <i class="bi bi-bar-chart fs-1 d-block mb-2 opacity-25"></i>
              Aucune performance enregistrée encore.<br>
              <a href="?controller=performance&action=create" class="btn btn-sm btn-outline-primary mt-3">
                Saisir ma première performance
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white border-0 pb-0 d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0"><i class="bi bi-calendar-week text-success"></i> Prochaines séances</h5>
          <a href="?controller=workout&action=index" class="btn btn-sm btn-outline-secondary">Tout voir</a>
        </div>
        <div class="card-body p-0">
          <?php if (empty($upcomingSessions)): ?>
            <div class="text-center text-muted py-4">
              <i class="bi bi-calendar-x fs-2 d-block mb-2 opacity-25"></i>
              Aucune séance planifiée
            </div>
          <?php else: ?>
            <ul class="list-group list-group-flush">
              <?php foreach ($upcomingSessions as $s): ?>
                <li class="list-group-item px-4">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <div class="fw-semibold"><?= htmlspecialchars($s['name'] ?? $s['title'] ?? 'Séance') ?></div>
                      <small class="text-muted">
                        <i class="bi bi-clock"></i>
                        <?= date('d/m/Y', strtotime($s['session_date'] ?? $s['date'] ?? 'now')) ?>
                      </small>
                    </div>
                    <a href="?controller=workout&action=show&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-eye"></i>
                    </a>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3 mt-2">
    <div class="col-md-4">
      <a href="?controller=workout&action=index" class="card border-0 shadow-sm text-decoration-none text-dark h-100 hover-lift">
        <div class="card-body text-center py-4">
          <i class="bi bi-activity fs-2 text-primary d-block mb-2"></i>
          <div class="fw-semibold">Mes séances</div>
          <small class="text-muted">Consulter le programme</small>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="?controller=performance&action=index" class="card border-0 shadow-sm text-decoration-none text-dark h-100 hover-lift">
        <div class="card-body text-center py-4">
          <i class="bi bi-trophy fs-2 text-warning d-block mb-2"></i>
          <div class="fw-semibold">Mes performances</div>
          <small class="text-muted">Historique et saisie</small>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="?controller=nutrition&action=index" class="card border-0 shadow-sm text-decoration-none text-dark h-100 hover-lift">
        <div class="card-body text-center py-4">
          <i class="bi bi-egg-fried fs-2 text-success d-block mb-2"></i>
          <div class="fw-semibold">Mon alimentation</div>
          <small class="text-muted">Plans nutritionnels</small>
        </div>
      </a>
    </div>
  </div>
</div>