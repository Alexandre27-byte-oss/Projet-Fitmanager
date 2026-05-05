<?php
/**
 * FitManager — Modèle Utilisateurs
 * Fichier : Model/UserModel.php
 * Rôle    : Authentification, récupération et gestion des comptes
 */

require_once ROOT_PATH . '/Model/BaseModel.php';

class UserModel extends BaseModel
{
    /**
     * Recherche un utilisateur par son adresse email
     * Utilisé lors de la connexion
     *
     * @param string $email Adresse email saisie
     * @return array|false Tableau avec les données ou false si non trouvé
     */
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, first_name, last_name, email, password_hash, role, is_active
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Vérifie les credentials de connexion (email + mot de passe bcrypt)
     * Journalise les tentatives échouées
     *
     * @param string $email    Email saisi
     * @param string $password Mot de passe en clair saisi
     * @return array|false Données utilisateur si OK, false si KO
     */
    public function authenticate(string $email, string $password): array|false
    {
        $user = $this->findByEmail($email);

        if (!$user) {
            error_log('[' . date('Y-m-d H:i:s') . '] LOGIN FAIL — email inconnu : ' . $email . PHP_EOL, 3, LOG_PATH);
            return false;
        }

        if (!(bool) $user['is_active']) {
            error_log('[' . date('Y-m-d H:i:s') . '] LOGIN FAIL — compte désactivé : ' . $email . PHP_EOL, 3, LOG_PATH);
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            error_log('[' . date('Y-m-d H:i:s') . '] LOGIN FAIL — mauvais mot de passe : ' . $email . PHP_EOL, 3, LOG_PATH);
            return false;
        }

        // Rehash si le coût bcrypt a changé depuis la dernière connexion
        if (password_needs_rehash($user['password_hash'], PASSWORD_BCRYPT, ['cost' => 12])) {
            $newHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $this->pdo->prepare('UPDATE users SET password_hash = :h WHERE id = :id')
                      ->execute([':h' => $newHash, ':id' => $user['id']]);
        }

        error_log('[' . date('Y-m-d H:i:s') . '] LOGIN OK — ' . $email . ' (role:' . $user['role'] . ')' . PHP_EOL, 3, LOG_PATH);
        return $user;
    }

    /**
     * Récupère un utilisateur par son ID
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, first_name, last_name, email, role, birth_date, objective, photo, is_active, created_at
             FROM users WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}
