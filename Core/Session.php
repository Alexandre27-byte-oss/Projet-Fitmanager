<?php
/**
 * FitManager — Gestionnaire de sessions et tokens CSRF
 * Fichier : Core/Session.php
 * Rôle    : Démarrer la session, gérer l'authentification et la protection CSRF
 */

class Session
{
    /**
     * Démarre la session avec des paramètres de sécurité renforcés
     * Doit être appelé une seule fois au début de chaque requête (dans index.php)
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Configuration sécurisée du cookie de session
            session_set_cookie_params([
                'lifetime' => SESSION_LIFETIME,
                'path'     => '/',
                'domain'   => '',
                'secure'   => isset($_SERVER['HTTPS']),  // HTTPS seulement en prod
                'httponly' => true,                       // Inaccessible via JavaScript
                'samesite' => 'Strict',                  // Protection CSRF cookie
            ]);
            session_start();
        }
    }

    /**
     * Authentifie l'utilisateur en session après connexion réussie
     * Régénère l'ID de session pour prévenir la fixation de session
     *
     * @param array $user Données utilisateur depuis la BDD
     */
    public static function login(array $user): void
    {
        // Régénération de l'ID de session (anti-session fixation)
        session_regenerate_id(true);

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_role']  = $user['role'];
        $_SESSION['user_name']  = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['logged_at']  = time();
    }

    /**
     * Déconnecte l'utilisateur, détruit la session proprement
     */
    public static function logout(): void
    {
        $_SESSION = [];

        // Supprime le cookie de session côté client
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    /**
     * Vérifie si un utilisateur est connecté
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    /**
     * Retourne le rôle de l'utilisateur connecté
     */
    public static function getRole(): string
    {
        return $_SESSION['user_role'] ?? '';
    }

    /**
     * Retourne l'ID de l'utilisateur connecté
     */
    public static function getUserId(): int
    {
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    /**
     * Vérifie si l'utilisateur a le rôle coach
     */
    public static function isCoach(): bool
    {
        return self::getRole() === 'coach';
    }

    /**
     * Vérifie si l'utilisateur a le rôle membre
     */
    public static function isMember(): bool
    {
        return self::getRole() === 'member';
    }

    /**
     * Génère un token CSRF unique et le stocke en session
     * @return string Token CSRF hexadécimal
     */
    public static function generateCsrfToken(): string
    {
        $token = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    /**
     * Valide le token CSRF soumis dans un formulaire POST
     * @param string $token Token reçu depuis $_POST
     * @return bool Vrai si le token est valide
     */
    public static function validateCsrfToken(string $token): bool
    {
        if (empty($_SESSION['csrf_token'])) {
            return false;
        }
        // Comparaison sécurisée (timing-safe) pour éviter les attaques temporelles
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Stocke un message flash (succès, erreur, info) en session
     * @param string $type    Type : 'success' | 'error' | 'info' | 'warning'
     * @param string $message Texte du message
     */
    public static function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    /**
     * Récupère et supprime les messages flash
     * @return array Tableau [type => message]
     */
    public static function getFlash(): array
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }
}
