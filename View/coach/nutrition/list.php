<?php /* View/coach/nutrition/list.php */ $pageTitle = 'Plans alimentaires'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 fw-bold mb-0"><i class="bi bi-egg-fried text-warning me-2"></i>Plans alimentaires</h2>
    <a href="?controller=nutrition&action=create" class="btn btn-warning btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouveau plan
    </a>
</div>
<?php if (!empty($members)): ?>
<form method="GET" class="mb-3">
    <input type="hidden" name="controller" value="nutrition">
    <input type="hidden" name="action" value="index">
    <select name="member_id" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
        <?php foreach ($members as $m): ?>
            <option value="<?= $m['id'] ?>" <?= $m['id']==$selectedMemberId ? 'selected' : '' ?>>
                <?= htmlspecialchars($m['first_name'].' '.$m['last_name'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>
<?php endif; ?>
<div class="card shadow-sm"><div class="card-body p-0">
<?php if (empty($plans)): ?>
    <div class="p-5 text-center text-muted"><i class="bi bi-egg-fried fs-1 d-block mb-2"></i>Aucun plan alimentaire.</div>
<?php else: ?>
<div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Plan</th><th>Du</th><th>Au</th><th>Repas</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($plans as $p): ?>
    <tr>
        <td><strong><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
        <td class="small"><?= htmlspecialchars($p['start_date'], ENT_QUOTES, 'UTF-8') ?></td>
        <td class="small"><?= $p['end_date'] ? htmlspecialchars($p['end_date'], ENT_QUOTES, 'UTF-8') : '<span class="text-muted">Ouvert</span>' ?></td>
        <td><span class="badge bg-secondary"><?= $p['meal_count'] ?></span></td>
        <td class="text-end">
            <a href="?controller=nutrition&action=show&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php if ($totalPages > 1): include VIEW_PATH . '/shared/pagination.php'; endif; ?>
<?php endif; ?>
</div></div>
