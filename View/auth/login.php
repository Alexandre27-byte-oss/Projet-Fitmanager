<?php
/**
 * FitManager — Vue : Formulaire de connexion
 * Fichier : View/auth/login.php
 * Variables reçues : $csrfToken, $errors?, $email?
 */
$pageTitle = 'Connexion';
?>

<div class="row justify-content-center mt-5">
    <div class="col-12 col-sm-10 col-md-6 col-lg-4">

        <!-- Carte de connexion -->
        <div class="card shadow-sm">
            <div class="card-body p-4">

                <!-- Logo et titre -->
                <div class="text-center mb-4">
                    <i class="bi bi-lightning-charge-fill text-warning fs-1"></i>
                    <h1 class="h4 mt-2 fw-bold"><?= APP_NAME ?></h1>
                    <p class="text-muted small">Espace entraînement & nutrition</p>
                </div>

                <!-- Affichage des erreurs -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger py-2" role="alert">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Formulaire de connexion -->
                <form action="?controller=auth&action=login" method="POST" novalidate>

                    <!-- Token CSRF caché -->
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                    <!-- Champ Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Adresse email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control <?= !empty($errors) ? 'is-invalid' : '' ?>"
                                value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="votre@email.fr"
                                required
                                autofocus
                                autocomplete="email"
                            >
                        </div>
                    </div>

                    <!-- Champ Mot de passe -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control <?= !empty($errors) ? 'is-invalid' : '' ?>"
                                placeholder="••••••••"
                                required
                                autocomplete="current-password"
                            >
                            <!-- Bouton œil pour afficher/masquer le mot de passe -->
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                                    aria-label="Afficher/masquer le mot de passe">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Bouton de connexion -->
                    <button type="submit" class="btn btn-warning w-100 fw-bold py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i>
                        Se connecter
                    </button>

                </form>

            </div><!-- /.card-body -->
        </div><!-- /.card -->

        <!-- Comptes de test (à retirer en production) -->
        <?php if (defined('APP_DEBUG') && APP_DEBUG): ?>
        <div class="card mt-3 border-warning">
            <div class="card-body py-2">
                <p class="mb-1 small fw-bold text-warning">
                    <i class="bi bi-bug me-1"></i>Comptes de test (mode DEBUG)
                </p>
                <small class="text-muted">
                    Coach&nbsp;: sophie.marchand@fitmanager.fr<br>
                    Adhérent&nbsp;: lucas.dupont@email.fr<br>
                    Mot de passe&nbsp;: <code>Fitmanager2025!</code>
                </small>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<script>
/* Toggle affichage mot de passe */
document.getElementById('togglePassword').addEventListener('click', function () {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
});
</script>
