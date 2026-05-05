<?php /* View/coach/workouts/list.php */ $pageTitle = 'Séances'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 fw-bold mb-0"><i class="bi bi-calendar3 text-warning me-2"></i>Séances</h2>
    <a href="?controller=workout&action=create" class="btn btn-warning btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle séance
    </a>
</div>
<?php if (!empty($members)): ?>
<form method="GET" class="mb-3">
    <input type="hidden" name="controller" value="workout">
    <input type="hidden" name="action" value="index">
    <div class="row g-2 align-items-end">
        <div class="col-auto">
            <label class="form-label small fw-semibold">Adhérent</label>
            <select name="member_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($members as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= $m['id'] == $selectedMemberId ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['first_name'].' '.$m['last_name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</form>
<?php endif; ?>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($sessions)): ?>
            <div class="p-5 text-center text-muted"><i class="bi bi-calendar-x fs-1 d-block mb-3"></i>Aucune séance planifiée.</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Date</th><th>Séance</th><th class="d-none d-md-table-cell">Exercices</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($sessions as $s): ?>
                <tr>
                    <td class="small"><?= htmlspecialchars($s['session_date'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><strong><?= htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td class="d-none d-md-table-cell"><span class="badge bg-secondary"><?= $s['exercise_count'] ?></span></td>
                    <td class="text-end">
                        <a href="?controller=workout&action=show&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="?controller=workout&action=edit&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($totalPages > 1): include VIEW_PATH . '/shared/pagination.php'; endif; ?>
        <?php endif; ?>
    </div>
</div>
