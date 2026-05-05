<?php
/**
 * FitManager — Contrôleur Nutrition
 * Fichier : Controller/NutritionController.php
 */

require_once ROOT_PATH . '/Controller/BaseController.php';
require_once ROOT_PATH . '/Model/NutritionModel.php';
require_once ROOT_PATH . '/Model/MemberModel.php';

class NutritionController extends BaseController
{
    private NutritionModel $model;
    private MemberModel    $memberModel;

    public function __construct()
    {
        $this->model       = new NutritionModel();
        $this->memberModel = new MemberModel();
    }

    /** Liste des plans alimentaires */
    public function index(): void
    {
        $userId = Session::getUserId();
        $page   = $this->currentPage();

        if (Session::isCoach()) {
            $member_id = $this->inputInt('member_id', 'GET');
            if (!$member_id) {
                $list = $this->memberModel->listByCoach($userId, 1);
                $member_id = !empty($list['data']) ? (int) $list['data'][0]['id'] : 0;
            }
            $result  = $member_id ? $this->model->listByMember($member_id, $page) : ['data' => [], 'total' => 0, 'pages' => 0];
            $members = $this->memberModel->listByCoach($userId, 1)['data'];
        } else {
            $member_id = $userId;
            $result    = $this->model->listByMember($member_id, $page);
            $members   = [];
            // Charger les repas pour chaque plan
            foreach ($result['data'] as &$plan) {
                $full = $this->model->findWithMeals($plan['id']);
                $plan['meals'] = $full ? $full['meals'] : [];
            }
            unset($plan);
        }

        $view = Session::isCoach() ? 'coach/nutrition/list' : 'member/nutrition/list';
        $this->render($view, [
            'plans'            => $result['data'],
            'totalPages'       => $result['pages'],
            'currentPage'      => $page,
            'members'          => $members,
            'selectedMemberId' => $member_id ?? 0,
        ]);
    }

    /** Détail d'un plan alimentaire avec ses repas */
    public function show(): void
    {
        $plan_id = $this->inputInt('id');
        $plan    = $this->model->findWithMeals($plan_id);

        if (!$plan) Router::error(404, 'Plan alimentaire introuvable.');

        if (Session::isMember() && $plan['member_id'] !== Session::getUserId()) {
            Router::error(403, 'Accès refusé.');
        }

        $view = Session::isCoach() ? 'coach/nutrition/show' : 'member/nutrition/list';
        $this->render($view, ['plan' => $plan]);
    }

    /** Formulaire de création (coach) */
    public function create(): void
    {
        $coach_id = Session::getUserId();
        $members  = $this->memberModel->listByCoach($coach_id, 1)['data'];

        $this->render('coach/nutrition/form', [
            'plan'      => null,
            'members'   => $members,
            'csrfToken' => Session::generateCsrfToken(),
        ]);
    }

    /** Enregistrement d'un plan (POST) */
    public function store(): void
    {
        $this->checkCsrf();
        $coach_id  = Session::getUserId();
        $member_id = $this->inputInt('member_id', 'POST');

        if (!$this->memberModel->findForCoach($member_id, $coach_id)) {
            Router::error(403, 'Adhérent non autorisé.');
        }

        $data = [
            'name'       => $this->inputStr('name'),
            'start_date' => $this->inputStr('start_date', 'POST'),
            'end_date'   => $this->inputStr('end_date', 'POST'),
            'notes'      => $this->inputStr('notes'),
        ];

        $plan_id = $this->model->create($data, $member_id, $coach_id);

        Session::setFlash('success', 'Plan alimentaire créé.');
        $this->redirect('?controller=nutrition&action=show&id=' . $plan_id);
    }

    /** Suppression d'un plan (POST) */
    public function delete(): void
    {
        $this->checkCsrf();
        $plan_id = $this->inputInt('id');
        $this->model->delete($plan_id);
        Session::setFlash('success', 'Plan alimentaire supprimé.');
        $this->redirect('?controller=nutrition&action=index');
    }

    public function edit(): void
    {
        $coach_id = Session::getUserId();
        $plan_id  = $this->inputInt('id');
        $plan     = $this->model->findWithMeals($plan_id);

        if (!$plan) Router::error(404, 'Plan introuvable.');

        $members = $this->memberModel->listByCoach($coach_id, 1)['data'];

        $this->render('coach/nutrition/form', [
            'plan'      => $plan,
            'members'   => $members,
            'csrfToken' => Session::generateCsrfToken(),
        ]);
    }

    public function update(): void
    {
        $this->checkCsrf();
        $coach_id = Session::getUserId();
        $plan_id  = $this->inputInt('id');

        $this->model->update($plan_id, $coach_id, [
            'name'            => $this->inputStr('name'),
            'start_date'      => $this->inputStr('start_date'),
            'end_date'        => $this->inputStr('end_date'),
            'calories_target' => $this->inputStr('calories_target'),
            'protein_g'       => $this->inputStr('protein_g'),
            'carbs_g'         => $this->inputStr('carbs_g'),
            'fat_g'           => $this->inputStr('fat_g'),
            'notes'           => $this->inputStr('notes'),
        ]);

        Session::setFlash('success', 'Plan mis à jour.');
        $this->redirect('?controller=nutrition&action=show&id=' . $plan_id);
    }
}