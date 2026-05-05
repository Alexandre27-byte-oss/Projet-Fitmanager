<?php
/**
 * FitManager — Modèle Séances
 * Fichier : Model/SessionModel.php
 * Rôle    : Lecture des séances planifiées et des exercices associés
 */

require_once ROOT_PATH . '/Model/BaseModel.php';

class SessionModel extends BaseModel
{
    /**
     * Récupère tous les exercices (session_exercises) disponibles pour un adhérent
     * Utilisé dans le formulaire de saisie de performance
     *
     * @param int $member_id ID de l'adhérent connecté
     * @return array Liste de {id, exercise_name, muscle_group, session_name, session_date, sets, reps}
     */
    public function getExercisesForMember(int $member_id): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT se.id, e.name AS exercise_name, e.muscle_group,
                    ws.name AS session_name, ws.session_date,
                    se.sets, se.reps, se.rest_seconds
             FROM session_exercises se
             JOIN exercises e         ON e.id  = se.exercise_id
             JOIN workout_sessions ws ON ws.id = se.session_id
             WHERE ws.member_id = :mid
             ORDER BY ws.session_date DESC, se.display_order ASC'
        );
        $stmt->execute([':mid' => $member_id]);
        return $stmt->fetchAll();
    }

    /**
     * Récupère les prochaines séances planifiées pour un adhérent
     *
     * @param int $member_id ID de l'adhérent
     * @param int $limit     Nombre maximum de séances à retourner
     * @return array
     */
    public function getUpcomingForMember(int $member_id, int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT ws.id, ws.name, ws.session_date, ws.notes,
                    COUNT(se.id) AS exercise_count
             FROM workout_sessions ws
             LEFT JOIN session_exercises se ON se.session_id = ws.id
             WHERE ws.member_id = :mid
               AND ws.session_date >= CURDATE()
             GROUP BY ws.id
             ORDER BY ws.session_date ASC
             LIMIT :lim'
        );
        $stmt->bindValue(':mid', $member_id, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit,     PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Compte le nombre de séances planifiées ce mois-ci par un coach
     *
     * @param int $coach_id ID du coach
     * @return int
     */
    public function countThisMonth(int $coach_id): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM workout_sessions
             WHERE coach_id = :cid
               AND YEAR(session_date)  = YEAR(CURDATE())
               AND MONTH(session_date) = MONTH(CURDATE())'
        );
        $stmt->execute([':cid' => $coach_id]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Liste paginée des séances d'un adhérent (coach ou adhérent)
     *
     * @param int $member_id ID de l'adhérent
     * @param int $page
     * @return array
     */
    public function listByMember(int $member_id, int $page = 1): array
    {
        $offset = $this->offset($page);

        $countStmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM workout_sessions WHERE member_id = :mid'
        );
        $countStmt->execute([':mid' => $member_id]);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->pdo->prepare(
            'SELECT ws.id, ws.name, ws.session_date, ws.notes,
                    u.first_name AS coach_first, u.last_name AS coach_last,
                    COUNT(se.id) AS exercise_count
             FROM workout_sessions ws
             JOIN users u ON u.id = ws.coach_id
             LEFT JOIN session_exercises se ON se.session_id = ws.id
             WHERE ws.member_id = :mid
             GROUP BY ws.id
             ORDER BY ws.session_date DESC
             LIMIT :lim OFFSET :off'
        );
        $stmt->bindValue(':mid', $member_id, PDO::PARAM_INT);
        $stmt->bindValue(':lim', PER_PAGE,   PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset,    PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'  => $stmt->fetchAll(),
            'total' => $total,
            'pages' => $this->totalPages($total),
        ];
    }

    /**
     * Détail complet d'une séance avec ses exercices
     *
     * @param int $session_id
     * @return array|false
     */
    public function findWithExercises(int $session_id): array|false
    {
        $stmtSession = $this->pdo->prepare(
            'SELECT ws.*, u.first_name AS coach_first, u.last_name AS coach_last
             FROM workout_sessions ws
             JOIN users u ON u.id = ws.coach_id
             WHERE ws.id = :id LIMIT 1'
        );
        $stmtSession->execute([':id' => $session_id]);
        $session = $stmtSession->fetch();

        if (!$session) return false;

        $stmtEx = $this->pdo->prepare(
            'SELECT se.id, se.sets, se.reps, se.rest_seconds, se.display_order,
                    e.name AS exercise_name, e.muscle_group, e.description
             FROM session_exercises se
             JOIN exercises e ON e.id = se.exercise_id
             WHERE se.session_id = :sid
             ORDER BY se.display_order ASC'
        );
        $stmtEx->execute([':sid' => $session_id]);
        $session['exercises'] = $stmtEx->fetchAll();

        return $session;
    }
}
