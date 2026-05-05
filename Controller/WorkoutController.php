<?php
/**
 * FitManager — Contrôleur Séances d'entraînement
 * Fichier : Controller/WorkoutController.php
 */

require_once ROOT_PATH . '/Controller/BaseController.php';
require_once ROOT_PATH . '/Model/SessionModel.php';
require_once ROOT_PATH . '/Model/MemberModel.php';

class WorkoutController extends BaseController
{
    private SessionModel $model;
    private MemberModel  $memberModel;

    public function __construct()
    {
        $this->model       = new SessionModel();
        $this->memberModel = new MemberModel();
    }

    /** Liste des séances (coach : toutes; adhérent : les siennes) */
    public function index(): void
    {
        $userId = Session::getUserId();
        $page   = $this->currentPage();

        if (Session::isCoach()) {
            // Coach peut filtrer par adhérent
            $member_id = $this->inputInt('member_id', 'GET');
            if (!$member_id) {
                // Par défaut, premier adhérent du coach
                $list = $this->memberModel->listByCoach($userId, 1);
                $member_id = !empty($list['data']) ? (int) $list['data'][0]['id'] : 0;
            }
            $result  = $member_id ? $this->model->listByMember($member_id, $page) : ['data' => [], 'total' => 0, 'pages' => 0];
            $members = $this->memberModel->listByCoach($userId, 1)['data'];
        } else {
            $member_id = $userId;
            $result    = $this->model->listByMember($member_id, $page);
            $members   = [];
        }

        $this->render(Session::isCoach() ? 'coach/workouts/list' : 'member/workouts/list', [
            'sessions'         => $result['data'],
            'totalPages'       => $result['pages'],
            'currentPage'      => $page,
            'members'          => $members,
            'selectedMemberId' => $member_id ?? 0,
        ]);
    }

    /** Détail d'une séance */
    public function show(): void
    {
        $session_id = $this->inputInt('id');
        $session    = $this->model->findWithExercises($session_id);

        if (!$session) Router::error(404, 'Séance introuvable.');

        // Sécurité : l'adhérent ne peut voir que ses propres séances
        if (Session::isMember() && $session['member_id'] !== Session::getUserId()) {
            Router::error(403, 'Accès refusé.');
        }

        $view = Session::isCoach() ? 'coach/workouts/show' : 'member/workouts/show';
        $this->render($view, ['session' => $session]);
    }

    /** Formulaire de création d'une séance (coach) */
    public function create(): void
    {
        $coach_id = Session::getUserId();
        $members  = $this->memberModel->listByCoach($coach_id, 1)['data'];

        $this->render('coach/workouts/form', [
            'session'   => null,
            'members'   => $members,
            'csrfToken' => Session::generateCsrfToken(),
        ]);
    }

    /** Enregistrement d'une nouvelle séance (POST) */
    public function store(): void
    {
        $this->checkCsrf();
        $coach_id  = Session::getUserId();
        $member_id = $this->inputInt('member_id', 'POST');
        $name      = $this->inputStr('name');
        $date      = $this->inputStr('session_date', 'POST');
        $notes     = $this->inputStr('notes');

        if (empty($name) || empty($date) || !$member_id) {
            Session::setFlash('error', 'Tous les champs obligatoires doivent être remplis.');
            $this->redirect('?controller=workout&action=create');
            return;
        }

        // Vérification que l'adhérent appartient au coach
        if (!$this->memberModel->findForCoach($member_id, $coach_id)) {
            Router::error(403, 'Adhérent non autorisé.');
        }

        $stmt = Database::getInstance()->getPdo()->prepare(
            'INSERT INTO workout_sessions (member_id, coach_id, name, session_date, notes)
             VALUES (:mid, :cid, :name, :date, :notes)'
        );
        $stmt->execute([
            ':mid'   => $member_id,
            ':cid'   => $coach_id,
            ':name'  => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            ':date'  => $date,
            ':notes' => !empty($notes) ? htmlspecialchars($notes, ENT_QUOTES, 'UTF-8') : null,
        ]);

        Session::setFlash('success', 'Séance créée avec succès.');
        $this->redirect('?controller=workout&action=index');
    }

    /** Formulaire de modification (coach) */
    public function edit(): void
    {
        $session_id = $this->inputInt('id');
        $session    = $this->model->findWithExercises($session_id);

        if (!$session || $session['coach_id'] !== Session::getUserId()) {
            Router::error(403, 'Accès refusé.');
        }

        $members = $this->memberModel->listByCoach(Session::getUserId(), 1)['data'];

        $this->render('coach/workouts/form', [
            'session'   => $session,
            'members'   => $members,
            'csrfToken' => Session::generateCsrfToken(),
        ]);
    }

    /** Mise à jour d'une séance (POST) */
    public function update(): void
    {
        $this->checkCsrf();
        $session_id = $this->inputInt('id');
        $name       = $this->inputStr('name');
        $date       = $this->inputStr('session_date', 'POST');
        $notes      = $this->inputStr('notes');

        $stmt = Database::getInstance()->getPdo()->prepare(
            'UPDATE workout_sessions SET name = :name, session_date = :date, notes = :notes
             WHERE id = :id AND coach_id = :cid'
        );
        $stmt->execute([
            ':name'  => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            ':date'  => $date,
            ':notes' => !empty($notes) ? htmlspecialchars($notes, ENT_QUOTES, 'UTF-8') : null,
            ':id'    => $session_id,
            ':cid'   => Session::getUserId(),
        ]);

        Session::setFlash('success', 'Séance mise à jour.');
        $this->redirect('?controller=workout&action=show&id=' . $session_id);
    }

    /** Suppression d'une séance (POST) */
    public function delete(): void
    {
        $this->checkCsrf();
        $session_id = $this->inputInt('id');

        $stmt = Database::getInstance()->getPdo()->prepare(
            'DELETE FROM workout_sessions WHERE id = :id AND coach_id = :cid'
        );
        $stmt->execute([':id' => $session_id, ':cid' => Session::getUserId()]);

        Session::setFlash('success', 'Séance supprimée.');
        $this->redirect('?controller=workout&action=index');
    }
}
