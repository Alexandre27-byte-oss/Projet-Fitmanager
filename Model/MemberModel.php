<?php
/**
 * FitManager — Modèle Adhérents
 * Fichier : Model/MemberModel.php
 * Rôle    : CRUD complet sur les profils adhérents (réservé au coach)
 */

require_once ROOT_PATH . '/Model/BaseModel.php';

class MemberModel extends BaseModel
{
    /**
     * Liste paginée des adhérents affectés à un coach
     *
     * @param int $coach_id ID du coach connecté
     * @param int $page     Page courante
     * @return array ['data' => [...], 'total' => int, 'pages' => int]
     */
    public function listByCoach(int $coach_id, int $page = 1): array
    {
        $offset = $this->offset($page);

        // Comptage total pour la pagination
        $countStmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM users u
             JOIN member_coach mc ON mc.member_id = u.id
             WHERE mc.coach_id = :coach_id AND u.role = "member" AND u.is_active = 1'
        );
        $countStmt->execute([':coach_id' => $coach_id]);
        $total = (int) $countStmt->fetchColumn();

        // Données de la page courante
        $stmt = $this->pdo->prepare(
            'SELECT u.id, u.first_name, u.last_name, u.email, u.birth_date, u.objective, u.photo, u.created_at
             FROM users u
             JOIN member_coach mc ON mc.member_id = u.id
             WHERE mc.coach_id = :coach_id AND u.role = "member" AND u.is_active = 1
             ORDER BY u.last_name ASC, u.first_name ASC
             LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':coach_id', $coach_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit',    PER_PAGE,   PDO::PARAM_INT);
        $stmt->bindValue(':offset',   $offset,    PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'  => $stmt->fetchAll(),
            'total' => $total,
            'pages' => $this->totalPages($total),
        ];
    }

    /**
     * Récupère le profil complet d'un adhérent (vérifie l'appartenance au coach)
     *
     * @param int $member_id ID de l'adhérent
     * @param int $coach_id  ID du coach (sécurité)
     * @return array|false
     */
    public function findForCoach(int $member_id, int $coach_id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.id, u.first_name, u.last_name, u.email, u.birth_date, u.objective, u.photo, u.is_active
             FROM users u
             JOIN member_coach mc ON mc.member_id = u.id
             WHERE u.id = :member_id AND mc.coach_id = :coach_id AND u.role = "member"
             LIMIT 1'
        );
        $stmt->execute([':member_id' => $member_id, ':coach_id' => $coach_id]);
        return $stmt->fetch();
    }

    /**
     * Crée un nouvel adhérent et l'affecte au coach
     *
     * @param array $data     Données du formulaire (first_name, last_name, email, password, birth_date, objective)
     * @param int   $coach_id ID du coach créateur
     * @return int ID du nouvel adhérent
     */
    public function create(array $data, int $coach_id): int
    {
        // Hash bcrypt du mot de passe provisoire
        $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $this->pdo->prepare(
            'INSERT INTO users (first_name, last_name, email, password_hash, role, birth_date, objective)
             VALUES (:fn, :ln, :email, :hash, "member", :bd, :obj)'
        );
        $stmt->execute([
            ':fn'    => htmlspecialchars(trim($data['first_name']), ENT_QUOTES, 'UTF-8'),
            ':ln'    => htmlspecialchars(trim($data['last_name']),  ENT_QUOTES, 'UTF-8'),
            ':email' => strtolower(trim($data['email'])),
            ':hash'  => $hash,
            ':bd'    => !empty($data['birth_date']) ? $data['birth_date'] : null,
            ':obj'   => !empty($data['objective'])  ? htmlspecialchars($data['objective'], ENT_QUOTES, 'UTF-8') : null,
        ]);

        $member_id = $this->lastInsertId();

        // Affectation coach ↔ adhérent
        $this->pdo->prepare(
            'INSERT INTO member_coach (member_id, coach_id) VALUES (:mid, :cid)'
        )->execute([':mid' => $member_id, ':cid' => $coach_id]);

        return $member_id;
    }

    /**
     * Met à jour le profil d'un adhérent (sans le mot de passe)
     *
     * @param int   $member_id ID de l'adhérent à modifier
     * @param array $data      Champs à mettre à jour
     * @return bool
     */
    public function update(int $member_id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users
             SET first_name = :fn, last_name = :ln, email = :email,
                 birth_date = :bd, objective = :obj
             WHERE id = :id AND role = "member"'
        );
        return $stmt->execute([
            ':fn'    => htmlspecialchars(trim($data['first_name']), ENT_QUOTES, 'UTF-8'),
            ':ln'    => htmlspecialchars(trim($data['last_name']),  ENT_QUOTES, 'UTF-8'),
            ':email' => strtolower(trim($data['email'])),
            ':bd'    => !empty($data['birth_date']) ? $data['birth_date'] : null,
            ':obj'   => !empty($data['objective'])  ? htmlspecialchars($data['objective'], ENT_QUOTES, 'UTF-8') : null,
            ':id'    => $member_id,
        ]);
    }

    /**
     * Désactive (soft delete) un adhérent — ne supprime pas les données
     *
     * @param int $member_id ID de l'adhérent
     * @param int $coach_id  Vérification appartenance
     * @return bool
     */
    public function softDelete(int $member_id, int $coach_id): bool
    {
        // Vérifie que l'adhérent appartient bien à ce coach
        if (!$this->findForCoach($member_id, $coach_id)) {
            return false;
        }
        $stmt = $this->pdo->prepare(
            'UPDATE users SET is_active = 0 WHERE id = :id AND role = "member"'
        );
        return $stmt->execute([':id' => $member_id]);
    }

    /**
     * Met à jour la photo de profil
     *
     * @param int    $member_id ID de l'adhérent
     * @param string $filename  Nom du fichier uploadé
     * @return bool
     */
    public function updatePhoto(int $member_id, string $filename): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET photo = :photo WHERE id = :id AND role = "member"'
        );
        return $stmt->execute([':photo' => $filename, ':id' => $member_id]);
    }

    /**
     * Vérifie si une adresse email est déjà utilisée (pour création/modification)
     *
     * @param string   $email     Email à tester
     * @param int|null $excludeId ID à exclure (utile lors d'une modification)
     * @return bool
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId) {
            $stmt = $this->pdo->prepare(
                'SELECT COUNT(*) FROM users WHERE email = :email AND id != :id'
            );
            $stmt->execute([':email' => strtolower($email), ':id' => $excludeId]);
        } else {
            $stmt = $this->pdo->prepare(
                'SELECT COUNT(*) FROM users WHERE email = :email'
            );
            $stmt->execute([':email' => strtolower($email)]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }
}
