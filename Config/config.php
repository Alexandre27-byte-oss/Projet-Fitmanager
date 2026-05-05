<?php
/**
 * FitManager — Configuration centrale de l'application
 * Fichier : Config/config.php
 * Rôle    : Constantes BDD, chemins, sécurité, affichage des erreurs
 */

// -----------------------------------------------------------------------------
// Environnement : mettre à false en production
// -----------------------------------------------------------------------------
define('APP_DEBUG', true);

if (APP_DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// -----------------------------------------------------------------------------
// Base de données
// -----------------------------------------------------------------------------
define('DB_HOST', '127.0.0.1:3307');
define('DB_NAME', 'fitmanager');
define('DB_USER', 'root');
define('DB_PASS', '');        // vide par défaut sur XAMPP/WAMP
define('DB_CHARSET', 'utf8mb4');

// -----------------------------------------------------------------------------
// Chemins absolus
// -----------------------------------------------------------------------------
define('ROOT_PATH',   dirname(__DIR__));               // Racine du projet
define('VIEW_PATH',   ROOT_PATH . '/View');
define('LOG_PATH',    ROOT_PATH . '/logs/app.log');
define('UPLOAD_PATH', ROOT_PATH . '/public/img/uploads');
define('UPLOAD_URL',  '/public/img/uploads');

// -----------------------------------------------------------------------------
// Application
// -----------------------------------------------------------------------------
define('APP_NAME',    'FitManager');
define('APP_VERSION', '1.0.0');
define('PER_PAGE',    10);          // Nombre d'éléments par page (pagination)

// -----------------------------------------------------------------------------
// Session
// -----------------------------------------------------------------------------
define('SESSION_LIFETIME', 7200);   // Durée de session en secondes (2h)
define('CSRF_TOKEN_LENGTH', 32);    // Longueur du token CSRF en octets

// -----------------------------------------------------------------------------
// Chemins vers les vues par défaut selon le rôle
// -----------------------------------------------------------------------------
define('COACH_DASHBOARD',  '?controller=dashboard&action=coach');
define('MEMBER_DASHBOARD', '?controller=dashboard&action=member');
define('LOGIN_URL',        '?controller=auth&action=login');
