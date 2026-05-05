<?php
/**
 * FitManager — Modèle Nutrition
 * Fichier : Model/NutritionModel.php
 */

require_once ROOT_PATH . '/Model/BaseModel.php';

class NutritionModel extends BaseModel
{
    /**
     * Liste paginée des plans alimentaires d'un adhérent
     */
    public function listByMember(int $member_id, int $page = 1): array
    {
        $offset = $this->offset($page);

        $countStmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM nutrition_plans WHERE member_id = :mid'
        );
        $countStmt->execute([':mid' => $member_id]);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->pdo->prepare(
            'SELECT np.id, np.name, np.start_date, np.end_date, np.notes,
                    np.calories_target, np.protein_g, np.carbs_g, np.fat_g,
                    u.first_name AS coach_first, u.last_name AS coach_last,
                    COUNT(m.id) AS meal_count
             FROM nutrition_plans np
             JOIN users u ON u.id = np.coach_id
             LEFT JOIN meals m ON m.plan_id = np.id
             WHERE np.member_id = :mid
             GROUP BY np.id
             ORDER BY np.start_date DESC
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
     * Plan complet avec ses repas
     */
    public function findWithMeals(int $plan_id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT np.*, u.first_name AS coach_first, u.last_name AS coach_last
             FROM nutrition_plans np
             JOIN users u ON u.id = np.coach_id
             WHERE np.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $plan_id]);
        $plan = $stmt->fetch();

        if (!$plan) return false;

        $stmtM = $this->pdo->prepare(
            'SELECT * FROM meals WHERE plan_id = :pid ORDER BY meal_time ASC'
        );
        $stmtM->execute([':pid' => $plan_id]);
        $plan['meals'] = $stmtM->fetchAll();

        return $plan;
    }

    /**
     * Crée un plan alimentaire
     */
    public function create(array $data, int $member_id, int $coach_id): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO nutrition_plans (member_id, coach_id, name, start_date, end_date, notes)
             VALUES (:mid, :cid, :name, :start, :end, :notes)'
        );
        $stmt->execute([
            ':mid'   => $member_id,
            ':cid'   => $coach_id,
            ':name'  => htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8'),
            ':start' => $data['start_date'],
            ':end'   => !empty($data['end_date']) ? $data['end_date'] : null,
            ':notes' => !empty($data['notes']) ? htmlspecialchars($data['notes'], ENT_QUOTES, 'UTF-8') : null,
        ]);
        return $this->lastInsertId();
    }

    public function update(int $plan_id, int $coach_id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE nutrition_plans SET name=:name, start_date=:start, end_date=:end,
             calories_target=:cal, protein_g=:prot, carbs_g=:carbs, fat_g=:fat, notes=:notes
             WHERE id=:id AND coach_id=:cid'
        );
        $stmt->execute([
            ':name'  => $data['name'],
            ':start' => $data['start_date'],
            ':end'   => !empty($data['end_date']) ? $data['end_date'] : null,
            ':cal'   => !empty($data['calories_target']) ? (int)$data['calories_target'] : null,
            ':prot'  => !empty($data['protein_g'])  ? (int)$data['protein_g']  : null,
            ':carbs' => !empty($data['carbs_g'])     ? (int)$data['carbs_g']     : null,
            ':fat'   => !empty($data['fat_g'])       ? (int)$data['fat_g']       : null,
            ':notes' => !empty($data['notes'])       ? $data['notes']            : null,
            ':id'    => $plan_id,
            ':cid'   => $coach_id,
        ]);
    }

    /**
     */
    public function delete(int $plan_id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM nutrition_plans WHERE id = :id');
        return $stmt->execute([':id' => $plan_id]);
    }
}