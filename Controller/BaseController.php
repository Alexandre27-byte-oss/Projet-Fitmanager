<?php
/**
 * FitManager — Contrôleur de base (classe abstraite)
 * Fichier : Controller/BaseController.php
 * Rôle    : Méthodes communes à tous les contrôleurs (rendu vue, redirection, validation)
 */

abstract class BaseController
{
    /**
     * Charge et affiche une vue en lui passant des variables
     *
     * @param string $viewPath Chemin relatif depuis View/ (ex: 'coach/members/list')
     * @param array  $data     Variables à extraire dans la vue
     */
    protected function render(string $viewPath, array $data = []): void
    {
        // Extrait le tableau $data en variables locales disponibles dans la vue
        extract($data);

        // Récupère les messages flash pour les afficher dans la vue
        $flash = Session::getFlash();

        // Charge le layout header
        require VIEW_PATH . '/layout/header.php';

        // Charge la vue demandée
        $file = VIEW_PATH . '/' . $viewPath . '.php';
        if (!file_exists($file)) {
            Router::error(500, 'Vue introuvable : ' . $viewPath);
        }
        require $file;

        // Charge le layout footer
        require VIEW_PATH . '/layout/footer.php';
    }

    /**
     * Redirige vers une URL
     */
    protected function redirect(string $url): void
    {
        Router::redirect($url);
    }

    /**
     * Vérifie le token CSRF et redirige avec erreur si invalide
     * À appeler en début de toute action POST
     */
    protected function checkCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!Session::validateCsrfToken($token)) {
            error_log('[' . date('Y-m-d H:i:s') . '] CSRF FAIL — user_id:' . Session::getUserId() . PHP_EOL, 3, LOG_PATH);
            Session::setFlash('error', 'Session expirée ou requête invalide. Veuillez réessayer.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? LOGIN_URL);
        }
    }

    /**
     * Récupère et sanitize un entier depuis $_GET ou $_POST
     */
    protected function inputInt(string $key, string $source = 'GET'): int
    {
        $value = $source === 'POST' ? ($_POST[$key] ?? 0) : ($_GET[$key] ?? 0);
        return (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }

    /**
     * Récupère et sanitize une chaîne depuis $_GET ou $_POST
     */
    protected function inputStr(string $key, string $source = 'POST'): string
    {
        $value = $source === 'POST' ? ($_POST[$key] ?? '') : ($_GET[$key] ?? '');
        return trim((string) $value);
    }

    /**
     * Récupère la page courante depuis l'URL (min 1)
     */
    protected function currentPage(): int
    {
        return max(1, $this->inputInt('page', 'GET'));
    }
}
