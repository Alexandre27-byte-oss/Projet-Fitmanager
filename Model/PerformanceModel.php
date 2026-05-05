<?php
/**
 * FitManager — Modèle Performances
 * Fichier : Model/PerformanceModel.php
 * Rôle    : CRUD performances adhérent, workflow brouillon → validé, données graphiques
 */

require_once ROOT_PATH . '/Model/BaseModel.php';

class PerformanceModel extends BaseModel
{
    /**
     * Liste paginée des performances d'un adhérent
     * Tri : date décroissante par défaut
     *
     * @param int    $member_id ID de l'adhérent
     * @param int    $page      Page courante
     * @param string $status    Filtre optionnel : 'draft' | 'validated' | '' (tous)
     * @return array ['data' => [...], 'total' => int, 'pages' => int]
     */
    public function listByMember(int $member_id, int $page = 1, string $status = ''): array
    {
        $offset = $this->offset($page);

        // Construction dynamique du filtre statut
        $statusFilter = $status ? 'AND p.status = :status' : '';

        $params = [':member_id' => $member_id];
        if ($status) {
            $params[':status'] = $status;
        }

        // Comptage
        $countSql = "SELECT COUNT(*) FROM performances p WHERE p.member_id = :member_id $statusFilter";
        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Données avec jointures pour afficher exercice et séance
        $sql = "SELECT p.id, p.perf_date, p.weight_kg, p.reps_done, p.feeling,
                       p.comment, p.status, p.validated_at, p.created_at,
                       e.name AS exercise_name, e.muscle_group,
                       ws.name AS session_name, ws.session_date
                FROM performances p
                JOIN session_exercises se ON se.id = p.session_ex_id
                JOIN exercises e          ON e.id  = se.exercise_id
                JOIN workout_sessions ws  ON ws.id = se.session_id
                WHERE p.member_id = :member_id $statusFilter
                ORDER BY p.perf_date DESC, p.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $params[':limit']  = PER_PAGE;
        $params[':offset'] = $offset;
        foreach ($params as $key => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($key, $value, $type);
        }
        $stmt->execute();

        return [
            'data'  => $stmt->fetchAll(),
            'total' => $total,
            'pages' => $this->totalPages($total),
        ];
    }

    /**
     * Récupère une performance par son ID (avec vérification propriété)
     *
     * @param int $perf_id   ID de la performance
     * @param int $member_id ID de l'adhérent (sécurité)
     * @return array|false
     */
    public function findForMember(int $perf_id, int $member_id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.*, e.name AS exercise_name, ws.name AS session_name
             FROM performances p
             JOIN session_exercises se ON se.id = p.session_ex_id
             JOIN exercises e          ON e.id  = se.exercise_id
             JOIN workout_sessions ws  ON ws.id = se.session_id
             WHERE p.id = :id AND p.member_id = :mid
             LIMIT 1'
        );
        $stmt->execute([':id' => $perf_id, ':mid' => $member_id]);
        return $stmt->fetch();
    }

    /**
     * Crée une nouvelle performance en statut "brouillon"
     *
     * @param array $data      Données du formulaire
     * @param int   $member_id ID de l'adhérent connecté
     * @return int ID de la nouvelle performance
     */
    public function create(array $data, int $member_id): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO performances
                (member_id, session_ex_id, perf_date, weight_kg, reps_done, feeling, comment, status)
             VALUES
                (:mid, :seid, :date, :weight, :reps, :feeling, :comment, "draft")'
        );
        $stmt->execute([
            ':mid'     => $member_id,
            ':seid'    => (int) $data['session_ex_id'],
            ':date'    => $data['perf_date'],
            ':weight'  => (float) str_replace(',', '.', $data['weight_kg']),
            ':reps'    => (int) $data['reps_done'],
            ':feeling' => (int) $data['feeling'],
            ':comment' => !empty($data['comment']) ? htmlspecialchars($data['comment'], ENT_QUOTES, 'UTF-8') : null,
        ]);
        return $this->lastInsertId();
    }

    /**
     * Met à jour une performance (seulement si statut "brouillon")
     *
     * @param int   $perf_id   ID de la performance
     * @param int   $member_id ID de l'adhérent (sécurité)
     * @param array $data      Nouvelles valeurs
     * @return bool
     */
    public function update(int $perf_id, int $member_id, array $data): bool
    {
        // Une performance validée ne peut plus être modifiée
        $stmt = $this->pdo->prepare(
            'UPDATE performances
             SET perf_date = :date, weight_kg = :weight, reps_done = :reps,
                 feeling = :feeling, comment = :comment
             WHERE id = :id AND member_id = :mid AND status = "draft"'
        );
        return $stmt->execute([
            ':date'    => $data['perf_date'],
            ':weight'  => (float) str_replace(',', '.', $data['weight_kg']),
            ':reps'    => (int) $data['reps_done'],
            ':feeling' => (int) $data['feeling'],
            ':comment' => !empty($data['comment']) ? htmlspecialchars($data['comment'], ENT_QUOTES, 'UTF-8') : null,
            ':id'      => $perf_id,
            ':mid'     => $member_id,
        ]);
    }

    /**
     * Supprime une performance (seulement si statut "brouillon")
     *
     * @param int $perf_id   ID de la performance
     * @param int $member_id ID de l'adhérent (sécurité)
     * @return bool
     */
    public function delete(int $perf_id, int $member_id): bool
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM performances
             WHERE id = :id AND member_id = :mid AND status = "draft"'
        );
        return $stmt->execute([':id' => $perf_id, ':mid' => $member_id]);
    }

    /**
     * Valide une performance : passage de "brouillon" à "validé"
     * Rend la performance visible au coach et la verrouille (non modifiable)
     *
     * @param int $perf_id   ID de la performance
     * @param int $member_id ID de l'adhérent (sécurité)
     * @return bool
     */
    public function validate(int $perf_id, int $member_id): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE performances
             SET status = "validated", validated_at = NOW()
             WHERE id = :id AND member_id = :mid AND status = "draft"'
        );
        return $stmt->execute([':id' => $perf_id, ':mid' => $member_id]);
    }

    /**
     * Récupère les données de progression pour les graphiques Chart.js (adhérent)
     * Retourne l'évolution du poids soulevé pour un exercice donné
     *
     * @param int $member_id   ID de l'adhérent
     * @param int $exercise_id ID de l'exercice (depuis la table exercises)
     * @return array Tableau de {date, weight_kg, reps_done, feeling}
     */
    public function getProgressionForChart(int $member_id, int $exercise_id): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.perf_date, p.weight_kg, p.reps_done, p.feeling
             FROM performances p
             JOIN session_exercises se ON se.id = p.session_ex_id
             WHERE p.member_id = :mid AND se.exercise_id = :eid
               AND p.status = "validated"
             ORDER BY p.perf_date ASC
             LIMIT 50'
        );
        $stmt->execute([':mid' => $member_id, ':eid' => $exercise_id]);
        return $stmt->fetchAll();
    }

    /**
     * Récupère les données graphiques agrégées pour le tableau de bord coach
     * Retourne le poids max par date pour un adhérent et un exercice
     *
     * @param int $member_id   ID de l'adhérent à analyser
     * @param int $exercise_id ID de l'exercice
     * @return array
     */
    public function getCoachChartData(int $member_id, int $exercise_id): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.perf_date,
                    MAX(p.weight_kg)  AS max_weight,
                    MAX(p.reps_done)  AS max_reps,
                    AVG(p.feeling)    AS avg_feeling
             FROM performances p
             JOIN session_exercises se ON se.id = p.session_ex_id
             WHERE p.member_id = :mid AND se.exercise_id = :eid
               AND p.status = "validated"
             GROUP BY p.perf_date
             ORDER BY p.perf_date ASC
             LIMIT 30'
        );
        $stmt->execute([':mid' => $member_id, ':eid' => $exercise_id]);
        return $stmt->fetchAll();
    }

    /**
     * Liste les exercices pour lesquels un adhérent a des performances validées
     * Utilisé pour alimenter le sélecteur de graphiques
     *
     * @param int $member_id ID de l'adhérent
     * @return array Tableau de {exercise_id, exercise_name, muscle_group}
     */
    public function getExercisesWithData(int $member_id): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT DISTINCT e.id AS exercise_id, e.name AS exercise_name, e.muscle_group
             FROM performances p
             JOIN session_exercises se ON se.id = p.session_ex_id
             JOIN exercises e          ON e.id  = se.exercise_id
             WHERE p.member_id = :mid AND p.status = "validated"
             ORDER BY e.name ASC'
        );
        $stmt->execute([':mid' => $member_id]);
        return $stmt->fetchAll();
    }
}
