<?php
/**
 * FitManager — Contrôleur Performances
 * Fichier : Controller/PerformanceController.php
 * Rôle    : CRUD performances adhérent + workflow brouillon → validé
 */

require_once ROOT_PATH . '/Controller/BaseController.php';
require_once ROOT_PATH . '/Model/PerformanceModel.php';
require_once ROOT_PATH . '/Model/SessionModel.php';

class PerformanceController extends BaseController
{
    private PerformanceModel $perfModel;
    private SessionModel     $sessionModel;

    public function __construct()
    {
        $this->perfModel    = new PerformanceModel();
        $this->sessionModel = new SessionModel();
    }

    /**
     * Liste paginée des performances de l'adhérent connecté
     * Filtre optionnel par statut (?status=draft|validated)
     */
    public function index(): void
    {
        $member_id = Session::getUserId();
        $page      = $this->currentPage();
        $status    = in_array($this->inputStr('status', 'GET'), ['draft', 'validated', ''])
                     ? $this->inputStr('status', 'GET') : '';

        $result = $this->perfModel->listByMember($member_id, $page, $status);

        $this->render('member/performances/list', [
            'performances' => $result['data'],
            'totalPages'   => $result['pages'],
            'currentPage'  => $page,
            'totalRows'    => $result['total'],
            'statusFilter' => $status,
            'csrfToken'    => Session::generateCsrfToken(),
        ]);
    }

    /**
     * Formulaire de saisie d'une nouvelle performance (GET)
     */
    public function create(): void
    {
        $member_id  = Session::getUserId();
        // Récupère les exercices disponibles pour cet adhérent
        $sessionExercises = $this->sessionModel->getExercisesForMember($member_id);

        $this->render('member/performances/form', [
            'sessionExercises' => $sessionExercises,
            'performance'      => null,
            'csrfToken'        => Session::generateCsrfToken(),
        ]);
    }

    /**
     * Enregistrement d'une nouvelle performance (POST)
     */
    public function store(): void
    {
        $this->checkCsrf();

        $member_id = Session::getUserId();
        $data      = $this->collectFormData();
        $errors    = $this->validateForm($data);

        if (!empty($errors)) {
            $sessionExercises = $this->sessionModel->getExercisesForMember($member_id);
            $this->render('member/performances/form', [
                'sessionExercises' => $sessionExercises,
                'performance'      => null,
                'errors'           => $errors,
                'old'              => $data,
                'csrfToken'        => Session::generateCsrfToken(),
            ]);
            return;
        }

        $this->perfModel->create($data, $member_id);
        Session::setFlash('success', 'Performance enregistrée en brouillon. Pensez à la valider pour la partager avec votre coach.');
        $this->redirect('?controller=performance&action=index');
    }

    /**
     * Formulaire de modification d'une performance (GET) — brouillon seulement
     */
    public function edit(): void
    {
        $member_id = Session::getUserId();
        $perf_id   = $this->inputInt('id');

        $performance = $this->perfModel->findForMember($perf_id, $member_id);

        if (!$performance) {
            Router::error(404, 'Performance introuvable.');
        }

        if ($performance['status'] === 'validated') {
            Session::setFlash('error', 'Une performance validée ne peut plus être modifiée.');
            $this->redirect('?controller=performance&action=index');
        }

        $sessionExercises = $this->sessionModel->getExercisesForMember($member_id);

        $this->render('member/performances/form', [
            'sessionExercises' => $sessionExercises,
            'performance'      => $performance,
            'csrfToken'        => Session::generateCsrfToken(),
        ]);
    }

    /**
     * Mise à jour d'une performance (POST)
     */
    public function update(): void
    {
        $this->checkCsrf();

        $member_id = Session::getUserId();
        $perf_id   = $this->inputInt('id');
        $data      = $this->collectFormData();
        $errors    = $this->validateForm($data);

        if (!empty($errors)) {
            $performance      = $this->perfModel->findForMember($perf_id, $member_id);
            $sessionExercises = $this->sessionModel->getExercisesForMember($member_id);
            $this->render('member/performances/form', [
                'sessionExercises' => $sessionExercises,
                'performance'      => $performance,
                'errors'           => $errors,
                'old'              => $data,
                'csrfToken'        => Session::generateCsrfToken(),
            ]);
            return;
        }

        $updated = $this->perfModel->update($perf_id, $member_id, $data);

        if (!$updated) {
            Session::setFlash('error', 'Modification impossible. La performance est peut-être déjà validée.');
        } else {
            Session::setFlash('success', 'Performance mise à jour avec succès.');
        }

        $this->redirect('?controller=performance&action=index');
    }

    /**
     * Suppression d'une performance (POST, brouillon seulement)
     */
    public function delete(): void
    {
        $this->checkCsrf();

        $member_id = Session::getUserId();
        $perf_id   = $this->inputInt('id');

        $deleted = $this->perfModel->delete($perf_id, $member_id);

        if (!$deleted) {
            Session::setFlash('error', 'Suppression impossible. La performance est peut-être déjà validée.');
        } else {
            Session::setFlash('success', 'Performance supprimée.');
        }

        $this->redirect('?controller=performance&action=index');
    }

    /**
     * Validation d'une performance : brouillon → validé (POST)
     * Rend la performance visible au coach et la verrouille
     */
    public function validate(): void
    {
        $this->checkCsrf();

        $member_id = Session::getUserId();
        $perf_id   = $this->inputInt('id');

        $validated = $this->perfModel->validate($perf_id, $member_id);

        if (!$validated) {
            Session::setFlash('error', 'Validation impossible. La performance est peut-être déjà validée.');
        } else {
            Session::setFlash('success', 'Performance validée — votre coach peut maintenant la consulter.');
        }

        $this->redirect('?controller=performance&action=index');
    }

    /**
     * Collecte et nettoie les données du formulaire de performance
     */
    private function collectFormData(): array
    {
        return [
            'session_ex_id' => $this->inputInt('session_ex_id', 'POST'),
            'perf_date'     => $this->inputStr('perf_date'),
            'weight_kg'     => $this->inputStr('weight_kg'),
            'reps_done'     => $this->inputInt('reps_done', 'POST'),
            'feeling'       => $this->inputInt('feeling', 'POST'),
            'comment'       => $this->inputStr('comment'),
        ];
    }

    /**
     * Valide les données du formulaire de performance
     * @return array Liste des messages d'erreur (vide si OK)
     */
    private function validateForm(array $data): array
    {
        $errors = [];

        if (empty($data['session_ex_id'])) {
            $errors[] = 'Veuillez sélectionner un exercice.';
        }

        if (empty($data['perf_date']) || !strtotime($data['perf_date'])) {
            $errors[] = 'Date de réalisation invalide.';
        }

        $weight = (float) str_replace(',', '.', $data['weight_kg']);
        if ($weight < 0 || $weight > 999) {
            $errors[] = 'Le poids doit être compris entre 0 et 999 kg.';
        }

        if ($data['reps_done'] < 1 || $data['reps_done'] > 999) {
            $errors[] = 'Le nombre de répétitions doit être compris entre 1 et 999.';
        }

        if ($data['feeling'] < 1 || $data['feeling'] > 5) {
            $errors[] = 'Le ressenti doit être compris entre 1 et 5.';
        }

        return $errors;
    }
}