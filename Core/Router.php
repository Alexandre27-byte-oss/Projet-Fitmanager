<?php
/**
 * FitManager — Routeur de l'application
 * Fichier : Core/Router.php
 * Rôle    : Analyser l'URL, instancier le bon contrôleur, vérifier les droits
 */

class Router
{
    /**
     * Table de routage : définit les contrôleurs et actions autorisés par rôle
     * Structure : 'controller' => ['action' => 'roles_autorisés[]']
     * 'any' = accessible à tout utilisateur connecté
     * 'guest' = accessible uniquement non connecté
     */
    private static array $routes = [
        'auth' => [
            'login'  => ['guest'],
            'logout' => ['any'],
        ],
        'dashboard' => [
            'coach'  => ['coach'],
            'member' => ['member'],
        ],
        'member' => [
            'index'  => ['coach'],
            'create' => ['coach'],
            'store'  => ['coach'],
            'edit'   => ['coach'],
            'update' => ['coach'],
            'delete' => ['coach'],
            'show'   => ['coach'],
        ],
        'workout' => [
            'index'        => ['coach', 'member'],
            'create'       => ['coach'],
            'store'        => ['coach'],
            'edit'         => ['coach'],
            'update'       => ['coach'],
            'delete'       => ['coach'],
            'show'         => ['coach', 'member'],
        ],
        'nutrition' => [
            'index'  => ['coach', 'member'],
            'create' => ['coach'],
            'store'  => ['coach'],
            'edit'   => ['coach'],
            'update' => ['coach'],
            'delete' => ['coach'],
            'show'   => ['coach', 'member'],
        ],
        'performance' => [
            'index'    => ['member'],
            'create'   => ['member'],
            'store'    => ['member'],
            'edit'     => ['member'],
            'update'   => ['member'],
            'delete'   => ['member'],
            'validate' => ['member'],
        ],
    ];

    /**
     * Point d'entrée du routeur — appelé depuis public/index.php
     * Lit les paramètres GET, vérifie les droits, instancie le contrôleur
     */
    public static function dispatch(): void
    {
        // Lecture et nettoyage des paramètres URL
        $controllerName = self::sanitize($_GET['controller'] ?? 'auth');
        $action         = self::sanitize($_GET['action']     ?? 'login');

        // Vérification que la route existe dans la table de routage
        if (!isset(self::$routes[$controllerName][$action])) {
            self::error(404, 'Page introuvable');
            return;
        }

        $allowedRoles = self::$routes[$controllerName][$action];

        // Gestion de l'accès selon le statut de connexion
        if (in_array('guest', $allowedRoles)) {
            // Route réservée aux non-connectés : rediriger si déjà connecté
            if (Session::isLoggedIn()) {
                self::redirectToDashboard();
                return;
            }
        } elseif (in_array('any', $allowedRoles)) {
            // Route accessible à tout utilisateur connecté
            if (!Session::isLoggedIn()) {
                Session::setFlash('error', 'Veuillez vous connecter pour accéder à cette page.');
                self::redirect(LOGIN_URL);
                return;
            }
        } else {
            // Route restreinte à certains rôles
            if (!Session::isLoggedIn()) {
                Session::setFlash('error', 'Veuillez vous connecter.');
                self::redirect(LOGIN_URL);
                return;
            }
            if (!in_array(Session::getRole(), $allowedRoles)) {
                error_log('[' . date('Y-m-d H:i:s') . '] ACCÈS REFUSÉ — user_id:'
                    . Session::getUserId() . ' tentative route:' . $controllerName . '/' . $action . PHP_EOL,
                    3, LOG_PATH);
                self::error(403, 'Accès refusé — vous n\'avez pas les droits nécessaires.');
                return;
            }
        }

        // Construction du nom de classe contrôleur (ex: 'member' → 'MemberController')
        $className = ucfirst($controllerName) . 'Controller';
        $classFile = ROOT_PATH . '/Controller/' . $className . '.php';

        if (!file_exists($classFile)) {
            self::error(500, 'Contrôleur introuvable : ' . $className);
            return;
        }

        require_once $classFile;

        if (!class_exists($className)) {
            self::error(500, 'Classe contrôleur manquante : ' . $className);
            return;
        }

        // Instanciation du contrôleur et appel de l'action
        $controller = new $className();

        if (!method_exists($controller, $action)) {
            self::error(500, 'Méthode introuvable : ' . $action);
            return;
        }

        $controller->$action();
    }

    /**
     * Redirige vers le tableau de bord selon le rôle de l'utilisateur connecté
     */
    public static function redirectToDashboard(): void
    {
        $url = Session::isCoach() ? COACH_DASHBOARD : MEMBER_DASHBOARD;
        self::redirect($url);
    }

    /**
     * Effectue une redirection HTTP
     * @param string $url URL de destination
     */
    public static function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Affiche une page d'erreur HTTP
     * @param int    $code    Code HTTP (403, 404, 500…)
     * @param string $message Message d'erreur à afficher
     */
    public static function error(int $code, string $message): void
    {
        http_response_code($code);
        require VIEW_PATH . '/shared/error.php';
        exit;
    }

    /**
     * Nettoie une chaîne pour usage en nom de contrôleur/action
     * N'autorise que les caractères alphanumériques et underscore
     */
    private static function sanitize(string $value): string
    {
        return preg_replace('/[^a-zA-Z0-9_]/', '', strtolower($value));
    }
}
