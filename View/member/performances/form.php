<?php
/**
 * FitManager — Vue : Formulaire de saisie/modification de performance
 * Fichier : View/member/performances/form.php
 * Variables : $sessionExercises, $performance (null si création), $csrfToken, $errors?, $old?
 */
$isEdit    = !empty($performance);
$pageTitle = $isEdit ? 'Modifier la performance' : 'Nouvelle performance';
$old       = $old ?? [];

/* Valeur à afficher dans le champ (modification : données BDD, création : soumission précédente ou vide) */
$val = function(string $field, mixed $default = '') use ($isEdit, $performance, $old): mixed {
    if (!empty($old[$field])) return $old[$field];
    if ($isEdit && isset($performance[$field])) return $performance[$field];
    return $default;
};
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="card-title mb-0 fw-bold">
                    <i class="bi bi-<?= $isEdit ? 'pencil' : 'plus-circle' ?> text-warning me-2"></i>
                    <?= $pageTitle ?>
                </h4>
            </div>
            <div class="card-body">

                <!-- Erreurs de validation -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $e): ?>
                                <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Info : performance verrouillée si validée -->
                <?php if ($isEdit && $performance['status'] === 'validated'): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-lock me-1"></i>
                        Cette performance est validée et ne peut plus être modifiée.
                    </div>
                <?php endif; ?>

                <form method="POST"
                      action="?controller=performance&action=<?= $isEdit ? 'update&id=' . $performance['id'] : 'store' ?>">

                    <!-- CSRF -->
                    <input type="hidden" name="csrf_token"
                           value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                    <!-- Sélecteur d'exercice -->
                    <div class="mb-3">
                        <label for="session_ex_id" class="form-label fw-semibold">
                            Exercice <span class="text-danger">*</span>
                        </label>
                        <select name="session_ex_id" id="session_ex_id"
                                class="form-select" required
                                <?= ($isEdit && $performance['status'] === 'validated') ? 'disabled' : '' ?>>
                            <option value="">— Choisir un exercice —</option>
                            <?php foreach ($sessionExercises as $se): ?>
                                <option value="<?= $se['id'] ?>"
                                    <?= $val('session_ex_id') == $se['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($se['exercise_name'], ENT_QUOTES, 'UTF-8') ?>
                                    (<?= htmlspecialchars($se['session_name'], ENT_QUOTES, 'UTF-8') ?>
                                     — <?= htmlspecialchars($se['session_date'], ENT_QUOTES, 'UTF-8') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Date de réalisation -->
                    <div class="mb-3">
                        <label for="perf_date" class="form-label fw-semibold">
                            Date de réalisation <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="perf_date" name="perf_date"
                               class="form-control"
                               value="<?= htmlspecialchars($val('perf_date', date('Y-m-d')), ENT_QUOTES, 'UTF-8') ?>"
                               max="<?= date('Y-m-d') ?>" required
                               <?= ($isEdit && $performance['status'] === 'validated') ? 'disabled' : '' ?>>
                    </div>

                    <!-- Poids et répétitions (2 colonnes) -->
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="weight_kg" class="form-label fw-semibold">
                                Poids (kg) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" id="weight_kg" name="weight_kg"
                                       class="form-control"
                                       value="<?= htmlspecialchars($val('weight_kg', '0'), ENT_QUOTES, 'UTF-8') ?>"
                                       min="0" max="999" step="0.5" required
                                       <?= ($isEdit && $performance['status'] === 'validated') ? 'disabled' : '' ?>>
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <label for="reps_done" class="form-label fw-semibold">
                                Répétitions <span class="text-danger">*</span>
                            </label>
                            <input type="number" id="reps_done" name="reps_done"
                                   class="form-control"
                                   value="<?= htmlspecialchars($val('reps_done', '0'), ENT_QUOTES, 'UTF-8') ?>"
                                   min="1" max="999" required
                                   <?= ($isEdit && $performance['status'] === 'validated') ? 'disabled' : '' ?>>
                        </div>
                    </div>

                    <!-- Ressenti (boutons radio visuels) -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Ressenti <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex gap-2 flex-wrap">
                            <?php
                            $feelingOptions = [
                                1 => '😫 Très difficile',
                                2 => '😓 Difficile',
                                3 => '😐 Normal',
                                4 => '💪 Facile',
                                5 => '🔥 Très facile',
                            ];
                            $currentFeeling = (int) $val('feeling', 3);
                            foreach ($feelingOptions as $value => $label):
                            ?>
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input visually-hidden" type="radio"
                                           name="feeling" id="feeling<?= $value ?>"
                                           value="<?= $value ?>"
                                           <?= $currentFeeling === $value ? 'checked' : '' ?>
                                           <?= ($isEdit && $performance['status'] === 'validated') ? 'disabled' : '' ?>>
                                    <label class="form-check-label btn btn-sm btn-outline-secondary"
                                           for="feeling<?= $value ?>">
                                        <?= $label ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Commentaire libre -->
                    <div class="mb-4">
                        <label for="comment" class="form-label fw-semibold">Commentaire (optionnel)</label>
                        <textarea id="comment" name="comment" class="form-control"
                                  rows="3" maxlength="1000"
                                  placeholder="Notes libres, ressenti, technique…"
                                  <?= ($isEdit && $performance['status'] === 'validated') ? 'disabled' : '' ?>><?= htmlspecialchars($val('comment', ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <?php if (!($isEdit && $performance['status'] === 'validated')): ?>
                    <!-- Boutons d'action -->
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="?controller=performance&action=index"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-x me-1"></i>Annuler
                        </a>
                        <button type="submit" class="btn btn-warning fw-semibold">
                            <i class="bi bi-<?= $isEdit ? 'floppy' : 'plus-lg' ?> me-1"></i>
                            <?= $isEdit ? 'Enregistrer les modifications' : 'Enregistrer en brouillon' ?>
                        </button>
                    </div>
                    <?php else: ?>
                    <a href="?controller=performance&action=index" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Retour à la liste
                    </a>
                    <?php endif; ?>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
/* Style actif sur les boutons radio ressenti */
document.querySelectorAll('input[name="feeling"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.querySelectorAll('label[for^="feeling"]').forEach(function(lbl) {
            lbl.classList.remove('btn-warning', 'text-dark');
            lbl.classList.add('btn-outline-secondary');
        });
        const activeLabel = document.querySelector('label[for="' + this.id + '"]');
        if (activeLabel) {
            activeLabel.classList.remove('btn-outline-secondary');
            activeLabel.classList.add('btn-warning', 'text-dark');
        }
    });
    /* Initialisation au chargement */
    if (radio.checked) radio.dispatchEvent(new Event('change'));
});
</script>