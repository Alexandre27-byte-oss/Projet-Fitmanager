<?php
/**
 * FitManager — Vue : Formulaire adhérent (création / modification)
 * Fichier : View/coach/members/form.php
 */
$isEdit    = !empty($member);
$pageTitle = $isEdit ? 'Modifier l\'adhérent' : 'Nouvel adhérent';
$old       = $old ?? [];

$val = function(string $f, mixed $d = '') use ($isEdit, $member, $old): mixed {
    if (!empty($old[$f])) return $old[$f];
    return $isEdit && isset($member[$f]) ? $member[$f] : $d;
};
?>
<div class="row justify-content-center">
<div class="col-12 col-lg-7">
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0 fw-bold">
            <i class="bi bi-person-<?= $isEdit ? 'gear' : 'plus' ?> text-warning me-2"></i><?= $pageTitle ?>
        </h4>
    </div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger py-2"><ul class="mb-0 ps-3">
                <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
            </ul></div>
        <?php endif; ?>
        <form method="POST" action="?controller=member&action=<?= $isEdit ? 'update&id='.$member['id'] : 'store' ?>"
              enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="row g-3">
                <div class="col-6">
                    <label class="form-label fw-semibold">Prénom *</label>
                    <input type="text" name="first_name" class="form-control" required
                           value="<?= htmlspecialchars($val('first_name'), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Nom *</label>
                    <input type="text" name="last_name" class="form-control" required
                           value="<?= htmlspecialchars($val('last_name'), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Email *</label>
                    <input type="email" name="email" class="form-control" required
                           value="<?= htmlspecialchars($val('email'), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <?php if (!$isEdit): ?>
                <div class="col-12">
                    <label class="form-label fw-semibold">Mot de passe provisoire *</label>
                    <input type="password" name="password" class="form-control" minlength="8" required>
                    <div class="form-text">8 caractères minimum. L'adhérent pourra le changer.</div>
                </div>
                <?php endif; ?>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Date de naissance</label>
                    <input type="date" name="birth_date" class="form-control"
                           value="<?= htmlspecialchars($val('birth_date', ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Objectif fitness</label>
                    <textarea name="objective" class="form-control" rows="3"><?= htmlspecialchars($val('objective', ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Photo de profil</label>
                    <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">JPEG / PNG / WEBP — max 2 Mo</div>
                </div>
            </div>
            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="?controller=member&action=index" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-warning fw-semibold">
                    <i class="bi bi-<?= $isEdit ? 'floppy' : 'person-plus' ?> me-1"></i>
                    <?= $isEdit ? 'Enregistrer' : 'Créer l\'adhérent' ?>
                </button>
            </div>
        </form>
    </div>
</div>
</div>
</div>