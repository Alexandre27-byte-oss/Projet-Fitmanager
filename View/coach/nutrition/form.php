<?php /** @var array|null $plan @var array $members @var string $csrfToken */
$isEdit = !empty($plan);
$pageTitle = $isEdit ? 'Modifier le plan' : 'Nouveau plan nutritionnel';
?>
<div class="container py-4" style="max-width:700px">
  <div class="mb-3">
    <a href="?controller=nutrition&action=index" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-left"></i> Retour
    </a>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
      <h5 class="mb-0 fw-semibold"><i class="bi bi-egg-fried text-success"></i> <?= $pageTitle ?></h5>
    </div>
    <div class="card-body">
      <form method="POST"
            action="?controller=nutrition&action=<?= $isEdit ? 'update&id='.$plan['id'] : 'store' ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <?php if (!$isEdit): ?>
        <div class="mb-3">
          <label class="form-label fw-semibold">Adhérent *</label>
          <select name="member_id" class="form-select" required>
            <option value="">— Choisir —</option>
            <?php foreach ($members as $m): ?>
              <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['first_name'].' '.$m['last_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>

        <div class="mb-3">
          <label class="form-label fw-semibold">Nom du plan *</label>
          <input type="text" name="name" class="form-control" required
                 value="<?= htmlspecialchars($plan['name'] ?? '') ?>">
        </div>

        <div class="row g-3 mb-3">
          <div class="col-sm-6">
            <label class="form-label fw-semibold">Date de début *</label>
            <input type="date" name="start_date" class="form-control" required
                   value="<?= $plan['start_date'] ?? date('Y-m-d') ?>">
          </div>
          <div class="col-sm-6">
            <label class="form-label fw-semibold">Date de fin</label>
            <input type="date" name="end_date" class="form-control"
                   value="<?= $plan['end_date'] ?? '' ?>">
          </div>
        </div>

        <h6 class="fw-semibold mt-4 mb-3">Objectifs journaliers</h6>
        <div class="row g-3 mb-3">
          <div class="col-sm-6 col-md-3">
            <label class="form-label small">Calories (kcal)</label>
            <input type="number" name="calories_target" class="form-control" min="0"
                   value="<?= $plan['calories_target'] ?? '' ?>">
          </div>
          <div class="col-sm-6 col-md-3">
            <label class="form-label small">Protéines (g)</label>
            <input type="number" name="protein_g" class="form-control" min="0"
                   value="<?= $plan['protein_g'] ?? '' ?>">
          </div>
          <div class="col-sm-6 col-md-3">
            <label class="form-label small">Glucides (g)</label>
            <input type="number" name="carbs_g" class="form-control" min="0"
                   value="<?= $plan['carbs_g'] ?? '' ?>">
          </div>
          <div class="col-sm-6 col-md-3">
            <label class="form-label small">Lipides (g)</label>
            <input type="number" name="fat_g" class="form-control" min="0"
                   value="<?= $plan['fat_g'] ?? '' ?>">
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label fw-semibold">Notes</label>
          <textarea name="notes" class="form-control" rows="3"><?= htmlspecialchars($plan['notes'] ?? '') ?></textarea>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-check-lg"></i> <?= $isEdit ? 'Enregistrer' : 'Créer le plan' ?>
          </button>
          <a href="?controller=nutrition&action=index" class="btn btn-outline-secondary">Annuler</a>
        </div>
      </form>
    </div>
  </div>
</div>