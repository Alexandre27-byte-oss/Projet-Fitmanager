<?php
/**
 * FitManager — Contrôleur d'authentification
 * Fichier : Controller/AuthController.php
 * Rôle    : Gestion de la connexion et de la déconnexion sécurisées
 */

require_once ROOT_PATH . '/Controller/BaseController.php';
require_once ROOT_PATH . '/Model/UserModel.php';

class AuthController extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Affiche le formulaire de connexion (GET)
     * ou traite la soumission (POST)
     */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processLogin();
        } else {
            // Génère un token CSRF à inclure dans le formulaire
            $csrfToken = Session::generateCsrfToken();
            $this->render('auth/login', ['csrfToken' => $csrfToken]);
        }
    }

    /**
     * Traitement du formulaire de connexion (POST)
     */
    private function processLogin(): void
    {
        // 1. Vérification CSRF
        $this->checkCsrf();

        // 2. Récupération et nettoyage des champs
        $email    = strtolower(trim($this->inputStr('email')));
        $password = $this->inputStr('password');

        // 3. Validation basique des champs
        $errors = [];
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse email invalide.';
        }
        if (empty($password)) {
            $errors[] = 'Le mot de passe est requis.';
        }

        if (!empty($errors)) {
            $csrfToken = Session::generateCsrfToken();
            $this->render('auth/login', [
                'csrfToken' => $csrfToken,
                'errors'    => $errors,
                'email'     => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
            ]);
            return;
        }

        // 4. Authentification (vérification bcrypt dans le modèle)
        $user = $this->userModel->authenticate($email, $password);

        if (!$user) {
            // Message volontairement générique (ne révèle pas si l'email existe)
            $csrfToken = Session::generateCsrfToken();
            $this->render('auth/login', [
                'csrfToken' => $csrfToken,
                'errors'    => ['Email ou mot de passe incorrect.'],
                'email'     => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
            ]);
            return;
        }

        // 5. Ouverture de session sécurisée (régénération ID dans Session::login)
        Session::login($user);

        // 6. Redirection selon le rôle
        Router::redirectToDashboard();
    }

    /**
     * Déconnecte l'utilisateur et redirige vers la page de login
     */
    public function logout(): void
    {
        Session::logout();
        Session::setFlash('success', 'Vous avez été déconnecté avec succès.');
        $this->redirect(LOGIN_URL);
    }
}