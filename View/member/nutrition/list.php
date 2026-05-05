<?php /** @var array $plans */ ?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0"><i class="bi bi-egg-fried text-success"></i> Mon alimentation</h1>
  </div>

  <?php if (empty($plans)): ?>
    <div class="text-center text-muted py-5">
      <i class="bi bi-egg-fried fs-1 d-block mb-3 opacity-25"></i>
      Aucun plan nutritionnel assigné pour le moment.<br>
      <small>Votre coach vous en créera un prochainement.</small>
    </div>
  <?php else: ?>
    <?php foreach ($plans as $plan): ?>
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
          <h5 class="mb-0 fw-semibold"><?= htmlspecialchars($plan['name']) ?></h5>
          <div class="d-flex gap-2 align-items-center">
            <small class="text-muted">
              <?= date('d/m/Y', strtotime($plan['start_date'])) ?>
              →
              <?= $plan['end_date'] ? date('d/m/Y', strtotime($plan['end_date'])) : '…' ?>
            </small>
          </div>
        </div>

        <?php if (!empty($plan['description'])): ?>
          <div class="card-body pb-0">
            <p class="text-muted mb-0"><?= nl2br(htmlspecialchars($plan['description'])) ?></p>
          </div>
        <?php endif; ?>

        <!-- Objectifs nutritionnels -->
        <?php if (!empty($plan['calories_target']) || !empty($plan['protein_g'])): ?>
          <div class="card-body">
            <h6 class="fw-semibold mb-3">Objectifs journaliers</h6>
            <div class="row g-3">
              <?php if (!empty($plan['calories_target'])): ?>
                <div class="col-6 col-md-3">
                  <div class="text-center p-3 bg-light rounded">
                    <div class="fw-bold fs-5 text-danger"><?= $plan['calories_target'] ?></div>
                    <div class="small text-muted">kcal</div>
                  </div>
                </div>
              <?php endif; ?>
              <?php if (!empty($plan['protein_g'])): ?>
                <div class="col-6 col-md-3">
                  <div class="text-center p-3 bg-light rounded">
                    <div class="fw-bold fs-5 text-primary"><?= $plan['protein_g'] ?>g</div>
                    <div class="small text-muted">Protéines</div>
                  </div>
                </div>
              <?php endif; ?>
              <?php if (!empty($plan['carbs_g'])): ?>
                <div class="col-6 col-md-3">
                  <div class="text-center p-3 bg-light rounded">
                    <div class="fw-bold fs-5 text-warning"><?= $plan['carbs_g'] ?>g</div>
                    <div class="small text-muted">Glucides</div>
                  </div>
                </div>
              <?php endif; ?>
              <?php if (!empty($plan['fat_g'])): ?>
                <div class="col-6 col-md-3">
                  <div class="text-center p-3 bg-light rounded">
                    <div class="fw-bold fs-5 text-success"><?= $plan['fat_g'] ?>g</div>
                    <div class="small text-muted">Lipides</div>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Repas -->
        <?php if (!empty($plan['meals'])): ?>
          <div class="card-body pt-0">
            <h6 class="fw-semibold mb-3">Repas</h6>
            <div class="row g-2">
              <?php foreach ($plan['meals'] as $meal): ?>
                <div class="col-md-6">
                  <div class="border rounded p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <span class="fw-semibold"><?= htmlspecialchars($meal['name']) ?></span>
                      <?php if (!empty($meal['time_of_day'])): ?>
                        <small class="text-muted"><?= htmlspecialchars($meal['time_of_day']) ?></small>
                      <?php endif; ?>
                    </div>
                    <?php if (!empty($meal['description'])): ?>
                      <p class="small text-muted mb-1"><?= nl2br(htmlspecialchars($meal['description'])) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($meal['calories'])): ?>
                      <div class="d-flex gap-3 mt-2">
                        <span class="badge bg-danger bg-opacity-10 text-danger"><?= $meal['calories'] ?> kcal</span>
                        <?php if (!empty($meal['protein_g'])): ?>
                          <span class="badge bg-primary bg-opacity-10 text-primary"><?= $meal['protein_g'] ?>g prot.</span>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
