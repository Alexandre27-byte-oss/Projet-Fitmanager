<?php
/**
 * FitManager — Vue : Pages d'erreur
 * Fichier : View/shared/error.php
 * Variables disponibles : $code (HTTP), $message
 */
$httpCode    = $code    ?? http_response_code();
$errorMsg    = $message ?? 'Une erreur est survenue.';
$pageTitle   = 'Erreur ' . $httpCode;

$icons = [403 => 'shield-x', 404 => 'emoji-frown', 500 => 'bug'];
$icon  = $icons[$httpCode] ?? 'exclamation-triangle';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= APP_NAME ?> — Erreur <?= $httpCode ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">
<div class="text-center p-5">
    <i class="bi bi-<?= $icon ?> text-warning" style="font-size:4rem"></i>
    <h1 class="display-4 fw-bold mt-3"><?= $httpCode ?></h1>
    <p class="lead text-muted"><?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?></p>
    <a href="/" class="btn btn-warning mt-3">
        <i class="bi bi-house me-1"></i>Retour à l'accueil
    </a>
</div>
</body>
</html>
