<?php
/**
 * FitManager — Point d'entrée unique de l'application
 * Fichier : public/index.php
 * Rôle    : Bootstrap de l'application, chargement des dépendances, appel du Router
 */

// -----------------------------------------------------------------------------
// Chargement de la configuration
// -----------------------------------------------------------------------------
require_once dirname(__DIR__) . '/Config/config.php';

// -----------------------------------------------------------------------------
// Chargement des classes Core (ordre important : Database avant les modèles)
// -----------------------------------------------------------------------------
require_once ROOT_PATH . '/Core/Database.php';
require_once ROOT_PATH . '/Core/Session.php';
require_once ROOT_PATH . '/Core/Router.php';

// -----------------------------------------------------------------------------
// Démarrage sécurisé de la session
// -----------------------------------------------------------------------------
Session::start();

// -----------------------------------------------------------------------------
// Dispatch de la requête vers le bon contrôleur/action
// -----------------------------------------------------------------------------
try {
    Router::dispatch();
} catch (RuntimeException $e) {
    // Erreur applicative (BDD inaccessible, fichier manquant…)
    error_log('[' . date('Y-m-d H:i:s') . '] RUNTIME ERROR : ' . $e->getMessage() . PHP_EOL, 3, LOG_PATH);
    http_response_code(500);
    echo '<h1>Erreur interne</h1><p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
}
