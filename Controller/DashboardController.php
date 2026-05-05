<?php
/**
 * FitManager — Contrôleur Tableaux de bord
 * Fichier : Controller/DashboardController.php
 * Rôle    : Prépare les données agrégées pour les graphiques Chart.js (coach + adhérent)
 */

require_once ROOT_PATH . '/Controller/BaseController.php';
require_once ROOT_PATH . '/Model/MemberModel.php';
require_once ROOT_PATH . '/Model/PerformanceModel.php';
require_once ROOT_PATH . '/Model/SessionModel.php';

class DashboardController extends BaseController
{
    private MemberModel      $memberModel;
    private PerformanceModel $perfModel;
    private SessionModel     $sessionModel;

    public function __construct()
    {
        $this->memberModel  = new MemberModel();
        $this->perfModel    = new PerformanceModel();
        $this->sessionModel = new SessionModel();
    }

    /**
     * Tableau de bord du coach
     * Affiche : liste adhérents récents + graphiques multi-adhérents
     */
    public function coach(): void
    {
        $coach_id = Session::getUserId();

        // Liste des adhérents du coach (page 1, résumé)
        $membersResult = $this->memberModel->listByCoach($coach_id, 1);
        $members = $membersResult['data'];

        // Sélection de l'adhérent à analyser (via ?member_id= ou premier de la liste)
        $selected_member_id = $this->inputInt('member_id', 'GET');
        if (!$selected_member_id && !empty($members)) {
            $selected_member_id = (int) $members[0]['id'];
        }

        // Exercices avec données disponibles pour l'adhérent sélectionné
        $exercisesWithData = [];
        $chartData         = [];

        if ($selected_member_id) {
            $exercisesWithData = $this->perfModel->getExercisesWithData($selected_member_id);

            // Exercice sélectionné pour le graphique (premier par défaut)
            $selected_exercise_id = $this->inputInt('exercise_id', 'GET');
            if (!$selected_exercise_id && !empty($exercisesWithData)) {
                $selected_exercise_id = (int) $exercisesWithData[0]['exercise_id'];
            }

            if ($selected_exercise_id) {
                $rawData = $this->perfModel->getCoachChartData($selected_member_id, $selected_exercise_id);

                // Formatage des données pour Chart.js (JSON)
                $chartData = [
                    'labels'     => array_column($rawData, 'perf_date'),
                    'weights'    => array_map('floatval', array_column($rawData, 'max_weight')),
                    'reps'       => array_map('intval',   array_column($rawData, 'max_reps')),
                    'feelings'   => array_map('floatval', array_column($rawData, 'avg_feeling')),
                ];
            }
        }

        // Statistiques globales pour le résumé du dashboard
        $stats = [
            'total_members'       => $membersResult['total'],
            'sessions_this_month' => $this->sessionModel->countThisMonth($coach_id),
        ];

        $this->render('coach/dashboard', [
            'members'              => $members,
            'stats'                => $stats,
            'exercisesWithData'    => $exercisesWithData,
            'chartDataJson'        => json_encode($chartData, JSON_THROW_ON_ERROR),
            'selectedMemberId'     => $selected_member_id,
            'selectedExerciseId'   => $selected_exercise_id ?? 0,
        ]);
    }

    /**
     * Tableau de bord de l'adhérent
     * Affiche : prochaines séances + graphique évolution personnelle
     */
    public function member(): void
    {
        $member_id = Session::getUserId();

        // Prochaines séances planifiées (max 5)
        $upcomingSessions = $this->sessionModel->getUpcomingForMember($member_id, 5);

        // Exercices avec données pour le graphique
        $exercisesWithData    = $this->perfModel->getExercisesWithData($member_id);
        $selected_exercise_id = $this->inputInt('exercise_id', 'GET');

        if (!$selected_exercise_id && !empty($exercisesWithData)) {
            $selected_exercise_id = (int) $exercisesWithData[0]['exercise_id'];
        }

        $chartData = [];
        if ($selected_exercise_id) {
            $rawData = $this->perfModel->getProgressionForChart($member_id, $selected_exercise_id);
            $chartData = [
                'labels'   => array_column($rawData, 'perf_date'),
                'weights'  => array_map('floatval', array_column($rawData, 'weight_kg')),
                'reps'     => array_map('intval',   array_column($rawData, 'reps_done')),
                'feelings' => array_map('intval',   array_column($rawData, 'feeling')),
            ];
        }

        // Résumé des performances : nombre total validées / brouillons
        $draftCount     = $this->perfModel->listByMember($member_id, 1, 'draft')['total'];
        $validatedCount = $this->perfModel->listByMember($member_id, 1, 'validated')['total'];

        $this->render('member/dashboard', [
            'upcomingSessions'   => $upcomingSessions,
            'exercisesWithData'  => $exercisesWithData,
            'chartDataJson'      => json_encode($chartData, JSON_THROW_ON_ERROR),
            'selectedExerciseId' => $selected_exercise_id,
            'draftCount'         => $draftCount,
            'validatedCount'     => $validatedCount,
        ]);
    }
}
