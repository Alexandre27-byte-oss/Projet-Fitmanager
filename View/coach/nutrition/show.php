<?php /** @var array $plan */ ?>
<div class="container py-4" style="max-width: 800px">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <a href="?controller=nutrition&action=index" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-left"></i> Retour
    </a>
    <a href="?controller=nutrition&action=edit&id=<?= $plan['id'] ?>" class="btn btn-sm btn-outline-primary">
      <i class="bi bi-pencil"></i> Modifier
    </a>
  </div>

  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
      <h5 class="mb-0 fw-semibold"><i class="bi bi-egg-fried text-success"></i> <?= htmlspecialchars($plan['name']) ?></h5>
      <small class="text-muted">
        <?= date('d/m/Y', strtotime($plan['start_date'])) ?>
        → <?= $plan['end_date'] ? date('d/m/Y', strtotime($plan['end_date'])) : '…' ?>
      </small>
    </div>
    <div class="card-body">
      <?php if (!empty($plan['notes'])): ?>
        <p class="text-muted mb-3"><?= nl2br(htmlspecialchars($plan['notes'])) ?></p>
      <?php endif; ?>

      <?php if (!empty($plan['calories_target']) || !empty($plan['protein_g'])): ?>
        <h6 class="fw-semibold mb-3">Objectifs journaliers</h6>
        <div class="row g-3 mb-4">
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
      <?php endif; ?>

      <?php if (!empty($plan['meals'])): ?>
        <h6 class="fw-semibold mb-3">Repas</h6>
        <div class="row g-2">
          <?php foreach ($plan['meals'] as $meal): ?>
            <div class="col-md-6">
              <div class="border rounded p-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="fw-semibold"><?= htmlspecialchars($meal['name']) ?></span>
                  <?php if (!empty($meal['meal_time'])): ?>
                    <small class="text-muted"><?= htmlspecialchars($meal['meal_time']) ?></small>
                  <?php endif; ?>
                </div>
                <?php if (!empty($meal['description'])): ?>
                  <p class="small text-muted mb-1"><?= nl2br(htmlspecialchars($meal['description'])) ?></p>
                <?php endif; ?>
                <?php if (!empty($meal['calories'])): ?>
                  <div class="d-flex gap-2 mt-2 flex-wrap">
                    <span class="badge bg-danger bg-opacity-10 text-danger"><?= $meal['calories'] ?> kcal</span>
                    <?php if (!empty($meal['protein_g'])): ?>
                      <span class="badge bg-primary bg-opacity-10 text-primary"><?= $meal['protein_g'] ?>g prot.</span>
                    <?php endif; ?>
                    <?php if (!empty($meal['carbs_g'])): ?>
                      <span class="badge bg-warning bg-opacity-10 text-warning"><?= $meal['carbs_g'] ?>g gluc.</span>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="text-muted">Aucun repas défini pour ce plan.</p>
      <?php endif; ?>
    </div>
  </div>
</div>