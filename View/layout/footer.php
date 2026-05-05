<!-- ============================================================
     FitManager — Fichier : View/layout/footer.php
     Rôle : Fermeture du layout + chargement des scripts JS
     ============================================================ -->

</main><!-- /.container-fluid -->

<footer class="footer bg-dark text-white-50 text-center py-3 mt-auto">
    <div class="container">
        <small>
            <?= APP_NAME ?> v<?= APP_VERSION ?>
            &mdash; BTS SIO SLAM
            &mdash; <?= date('Y') ?>
        </small>
    </div>
</footer>

<!-- Bootstrap 5 JS bundle (inclut Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js 4.x -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<!-- Scripts applicatifs FitManager -->
<script src="/public/js/app.js"></script>
<?php if (isset($loadCharts) && $loadCharts): ?>
<!-- Script graphiques Chart.js (chargé uniquement sur les pages avec graphiques) -->
<script src="/public/js/charts.js"></script>
<?php endif; ?>

</body>
</html>
