<?php
/**
 * FitManager — Contrôleur Adhérents
 * Fichier : Controller/MemberController.php
 * Rôle    : CRUD complet des adhérents (réservé au coach)
 */

require_once ROOT_PATH . '/Controller/BaseController.php';
require_once ROOT_PATH . '/Model/MemberModel.php';

class MemberController extends BaseController
{
    private MemberModel $model;

    public function __construct()
    {
        $this->model = new MemberModel();
    }

    /** Liste paginée des adhérents du coach */
    public function index(): void
    {
        $coach_id = Session::getUserId();
        $page     = $this->currentPage();
        $result   = $this->model->listByCoach($coach_id, $page);

        $this->render('coach/members/list', [
            'members'     => $result['data'],
            'totalPages'  => $result['pages'],
            'currentPage' => $page,
            'totalRows'   => $result['total'],
        ]);
    }

    /** Fiche détaillée d'un adhérent */
    public function show(): void
    {
        $coach_id  = Session::getUserId();
        $member_id = $this->inputInt('id');
        $member    = $this->model->findForCoach($member_id, $coach_id);

        if (!$member) Router::error(404, 'Adhérent introuvable.');

        $this->render('coach/members/show', ['member' => $member]);
    }

    /** Formulaire de création */
    public function create(): void
    {
        $this->render('coach/members/form', [
            'member'    => null,
            'csrfToken' => Session::generateCsrfToken(),
        ]);
    }

    /** Enregistrement d'un nouvel adhérent (POST) */
    public function store(): void
    {
        $this->checkCsrf();
        $coach_id = Session::getUserId();
        $data     = $this->collectData();
        $errors   = $this->validateData($data);

        if ($this->model->emailExists($data['email'])) {
            $errors[] = 'Cette adresse email est déjà utilisée.';
        }

        if (!empty($errors)) {
            $this->render('coach/members/form', [
                'member'    => null,
                'errors'    => $errors,
                'old'       => $data,
                'csrfToken' => Session::generateCsrfToken(),
            ]);
            return;
        }

        $member_id = $this->model->create($data, $coach_id);

        // Upload photo si présente
        $this->handlePhotoUpload($member_id);

        Session::setFlash('success', 'Adhérent créé avec succès.');
        $this->redirect('?controller=member&action=show&id=' . $member_id);
    }

    /** Formulaire de modification */
    public function edit(): void
    {
        $coach_id  = Session::getUserId();
        $member_id = $this->inputInt('id');
        $member    = $this->model->findForCoach($member_id, $coach_id);

        if (!$member) Router::error(404, 'Adhérent introuvable.');

        $this->render('coach/members/form', [
            'member'    => $member,
            'csrfToken' => Session::generateCsrfToken(),
        ]);
    }

    /** Mise à jour d'un adhérent (POST) */
    public function update(): void
    {
        $this->checkCsrf();
        $coach_id  = Session::getUserId();
        $member_id = $this->inputInt('id');
        $data      = $this->collectData();
        $errors    = $this->validateData($data, false); // pas de vérif password

        if ($this->model->emailExists($data['email'], $member_id)) {
            $errors[] = 'Cette adresse email est déjà utilisée par un autre compte.';
        }

        if (!empty($errors)) {
            $member = $this->model->findForCoach($member_id, $coach_id);
            $this->render('coach/members/form', [
                'member'    => $member,
                'errors'    => $errors,
                'old'       => $data,
                'csrfToken' => Session::generateCsrfToken(),
            ]);
            return;
        }

        // Vérification appartenance
        if (!$this->model->findForCoach($member_id, $coach_id)) {
            Router::error(403, 'Accès refusé.');
        }

        $this->model->update($member_id, $data);
        $this->handlePhotoUpload($member_id);

        Session::setFlash('success', 'Profil mis à jour.');
        $this->redirect('?controller=member&action=show&id=' . $member_id);
    }

    /** Désactivation (soft delete) d'un adhérent */
    public function delete(): void
    {
        $this->checkCsrf();
        $coach_id  = Session::getUserId();
        $member_id = $this->inputInt('id');

        $ok = $this->model->softDelete($member_id, $coach_id);

        if ($ok) {
            Session::setFlash('success', 'Adhérent désactivé.');
        } else {
            Session::setFlash('error', 'Impossible de désactiver cet adhérent.');
        }
        $this->redirect('?controller=member&action=index');
    }

    // ------------------------------------------------------------------
    // Méthodes privées
    // ------------------------------------------------------------------

    private function collectData(): array
    {
        return [
            'first_name' => $this->inputStr('first_name'),
            'last_name'  => $this->inputStr('last_name'),
            'email'      => strtolower($this->inputStr('email')),
            'password'   => $this->inputStr('password'),
            'birth_date' => $this->inputStr('birth_date', 'POST'),
            'objective'  => $this->inputStr('objective'),
        ];
    }

    private function validateData(array $data, bool $requirePassword = true): array
    {
        $errors = [];
        if (empty($data['first_name'])) $errors[] = 'Le prénom est requis.';
        if (empty($data['last_name']))  $errors[] = 'Le nom est requis.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse email invalide.';
        }
        if ($requirePassword && strlen($data['password']) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        return $errors;
    }

    /**
     * Traite l'upload de la photo de profil
     * Types autorisés : JPEG, PNG, WEBP — max 2 Mo
     */
    private function handlePhotoUpload(int $member_id): void
    {
        if (empty($_FILES['photo']['tmp_name'])) return;

        $file    = $_FILES['photo'];
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 2 * 1024 * 1024; // 2 Mo

        if (!in_array($file['type'], $allowed) || $file['size'] > $maxSize) {
            Session::setFlash('warning', 'Photo ignorée (format ou taille invalide).');
            return;
        }

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'member_' . $member_id . '_' . time() . '.' . strtolower($ext);
        $dest     = UPLOAD_PATH . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            $this->model->updatePhoto($member_id, $filename);
        }
    }
}
