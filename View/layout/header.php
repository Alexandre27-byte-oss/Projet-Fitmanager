<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> <?= isset($pageTitle) ? '— ' . htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') : '' ?></title>

    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Styles personnalisés FitManager -->
    <link href="/public/css/app.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php if (Session::isLoggedIn()): ?>
<!-- =========================================================
     NAVIGATION PRINCIPALE (utilisateurs connectés)
     Menu adapté au rôle : coach ou adhérent
     ========================================================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container-fluid">

        <!-- Logo / Nom de l'application -->
        <a class="navbar-brand fw-bold" href="<?= Session::isCoach() ? COACH_DASHBOARD : MEMBER_DASHBOARD ?>">
            <i class="bi bi-lightning-charge-fill text-warning me-1"></i>
            <?= APP_NAME ?>
        </a>

        <!-- Bouton hamburger mobile -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <?php if (Session::isCoach()): ?>
            <!-- ---- Menu Coach ---- -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= COACH_DASHBOARD ?>">
                        <i class="bi bi-speedometer2 me-1"></i>Tableau de bord
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?controller=member&action=index">
                        <i class="bi bi-people me-1"></i>Adhérents
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?controller=workout&action=index">
                        <i class="bi bi-calendar3 me-1"></i>Séances
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?controller=nutrition&action=index">
                        <i class="bi bi-egg-fried me-1"></i>Nutrition
                    </a>
                </li>
            </ul>
            <?php else: ?>
            <!-- ---- Menu Adhérent ---- -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= MEMBER_DASHBOARD ?>">
                        <i class="bi bi-speedometer2 me-1"></i>Mon tableau de bord
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?controller=workout&action=index">
                        <i class="bi bi-calendar3 me-1"></i>Mes séances
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?controller=nutrition&action=index">
                        <i class="bi bi-egg-fried me-1"></i>Mon plan alimentaire
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?controller=performance&action=index">
                        <i class="bi bi-graph-up me-1"></i>Mes performances
                    </a>
                </li>
            </ul>
            <?php endif; ?>

            <!-- Informations utilisateur + déconnexion -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-5"></i>
                        <span><?= htmlspecialchars($_SESSION['user_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                        <?php if (Session::isCoach()): ?>
                            <span class="badge bg-warning text-dark">Coach</span>
                        <?php else: ?>
                            <span class="badge bg-info text-dark">Adhérent</span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item text-danger" href="?controller=auth&action=logout">
                                <i class="bi bi-box-arrow-right me-1"></i>Se déconnecter
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>
<?php endif; ?>

<!-- =============================================================
     ZONE DE MESSAGES FLASH
     Affiché juste après la navbar, avant le contenu principal
     ============================================================= -->
<?php if (!empty($flash)): ?>
<div class="container-fluid mt-2">
    <?php foreach ($flash as $type => $message): ?>
        <?php
        // Correspondance type → classe Bootstrap
        $alertClass = match($type) {
            'success' => 'alert-success',
            'error'   => 'alert-danger',
            'warning' => 'alert-warning',
            default   => 'alert-info',
        };
        ?>
        <div class="alert <?= $alertClass ?> alert-dismissible fade show mb-0" role="alert">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- =============================================================
     CONTENU PRINCIPAL
     Chaque vue s'insère ici entre le header et le footer
     ============================================================= -->
<main class="container-fluid py-4">
