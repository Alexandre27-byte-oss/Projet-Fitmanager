<?php
$isEdit    = !empty($session);
$pageTitle = $isEdit ? 'Modifier la séance' : 'Nouvelle séance';
?>
<div class="row justify-content-center"><div class="col-12 col-lg-7">
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0 fw-bold"><i class="bi bi-calendar-plus text-warning me-2"></i><?= $pageTitle ?></h4>
    </div>
    <div class="card-body">
        <form method="POST" action="?controller=workout&action=<?= $isEdit ? 'update&id='.$session['id'] : 'store' ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="mb-3">
                <label class="form-label fw-semibold">Adhérent *</label>
                <select name="member_id" class="form-select" required>
                    <option value="">— Sélectionner —</option>
                    <?php foreach ($members as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= ($isEdit && $session['member_id']==$m['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['first_name'].' '.$m['last_name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nom de la séance *</label>
                <input type="text" name="name" class="form-control" required
                       value="<?= $isEdit ? htmlspecialchars($session['name'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Date *</label>
                <input type="date" name="session_date" class="form-control" required
                       value="<?= $isEdit ? htmlspecialchars($session['session_date'], ENT_QUOTES, 'UTF-8') : date('Y-m-d') ?>">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Instructions / Notes</label>
                <textarea name="notes" class="form-control" rows="4"><?= $isEdit ? htmlspecialchars($session['notes']??'', ENT_QUOTES, 'UTF-8') : '' ?></textarea>
            </div>
            <div class="d-flex gap-2 justify-content-end">
                <a href="?controller=workout&action=index" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-warning fw-semibold">
                    <i class="bi bi-floppy me-1"></i><?= $isEdit ? 'Enregistrer' : 'Créer la séance' ?>
                </button>
            </div>
        </form>
    </div>
</div>
</div></div>
