<?php
/**
 * FitManager — Vue : Fiche adhérent (coach)
 * Fichier : View/coach/members/show.php
 */
$pageTitle = $member['first_name'] . ' ' . $member['last_name'];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 fw-bold mb-0">
        <i class="bi bi-person-circle text-warning me-2"></i>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
    </h2>
    <div class="d-flex gap-2">
        <a href="?controller=member&action=edit&id=<?= $member['id'] ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <a href="?controller=member&action=index" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>
</div>
<div class="row g-4">
    <div class="col-12 col-md-4">
        <div class="card shadow-sm text-center">
            <div class="card-body py-4">
                <?php if ($member['photo']): ?>
                    <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($member['photo'], ENT_QUOTES, 'UTF-8') ?>"
                         class="rounded-circle mb-3" width="96" height="96" style="object-fit:cover" alt="">
                <?php else: ?>
                    <div class="rounded-circle bg-warning d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:96px;height:96px;font-size:2rem;font-weight:700">
                        <?= strtoupper(substr($member['first_name'],0,1).substr($member['last_name'],0,1)) ?>
                    </div>
                <?php endif; ?>
                <h5 class="fw-bold mb-0"><?= htmlspecialchars($member['first_name'].' '.$member['last_name'], ENT_QUOTES, 'UTF-8') ?></h5>
                <p class="text-muted small"><?= htmlspecialchars($member['email'], ENT_QUOTES, 'UTF-8') ?></p>
                <span class="badge bg-info text-dark">Adhérent</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-8">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-semibold text-muted mb-3">Informations</h6>
                <dl class="row">
                    <dt class="col-4 text-muted small">Date de naissance</dt>
                    <dd class="col-8"><?= $member['birth_date'] ? htmlspecialchars($member['birth_date'], ENT_QUOTES, 'UTF-8') : '—' ?></dd>
                    <dt class="col-4 text-muted small">Objectif</dt>
                    <dd class="col-8"><?= $member['objective'] ? htmlspecialchars($member['objective'], ENT_QUOTES, 'UTF-8') : '—' ?></dd>
                    <dt class="col-4 text-muted small">Inscrit le</dt>
                    <dd class="col-8"><?= htmlspecialchars($member['created_at'], ENT_QUOTES, 'UTF-8') ?></dd>
                </dl>
                <hr>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="?controller=workout&action=index&member_id=<?= $member['id'] ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-calendar3 me-1"></i>Ses séances
                    </a>
                    <a href="?controller=nutrition&action=index&member_id=<?= $member['id'] ?>" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-egg-fried me-1"></i>Son plan alimentaire
                    </a>
                    <a href="?controller=dashboard&action=coach&member_id=<?= $member['id'] ?>" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-graph-up me-1"></i>Ses performances
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
