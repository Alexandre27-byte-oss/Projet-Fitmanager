/**
 * FitManager — Graphiques Chart.js
 * Fichier : public/js/charts.js
 * Rôle    : Initialisation des graphiques sur les tableaux de bord
 * Dépend  : Chart.js 4.x (chargé avant ce script dans le footer)
 */

/* Vérifie que la variable CHART_DATA a été injectée par PHP */
if (typeof CHART_DATA !== 'undefined' && CHART_DATA.labels && CHART_DATA.labels.length > 0) {

    /* ---------- Palette de couleurs FitManager ---------- */
    const COLOR_PRIMARY   = 'rgba(255, 193, 7, 0.85)';   /* Jaune Bootstrap warning */
    const COLOR_SECONDARY = 'rgba(13, 202, 240, 0.75)';  /* Bleu Bootstrap info */
    const COLOR_GRID      = 'rgba(0, 0, 0, 0.06)';
    const COLOR_TEXT      = '#6c757d';

    /* Options de base communes à tous les graphiques */
    const baseOptions = {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(0,0,0,0.75)',
                titleFont: { size: 12 },
                bodyFont:  { size: 11 },
            },
        },
        scales: {
            x: {
                grid:  { color: COLOR_GRID },
                ticks: { color: COLOR_TEXT, font: { size: 10 }, maxTicksLimit: 8 },
            },
            y: {
                grid:  { color: COLOR_GRID },
                ticks: { color: COLOR_TEXT, font: { size: 11 } },
                beginAtZero: false,
            },
        },
    };

    /* ---------- Graphique 1 : Évolution du poids (courbe) ---------- */
    const ctxWeight = document.getElementById('chartWeight');
    if (ctxWeight) {
        new Chart(ctxWeight, {
            type: 'line',
            data: {
                labels: CHART_DATA.labels,
                datasets: [{
                    label:           'Poids soulevé (kg)',
                    data:            CHART_DATA.weights,
                    borderColor:     COLOR_PRIMARY,
                    backgroundColor: 'rgba(255, 193, 7, 0.12)',
                    borderWidth:     2.5,
                    pointRadius:     4,
                    pointBackgroundColor: COLOR_PRIMARY,
                    tension:         0.35,   /* Courbe légèrement lissée */
                    fill:            true,
                }],
            },
            options: {
                ...baseOptions,
                plugins: {
                    ...baseOptions.plugins,
                    tooltip: {
                        ...baseOptions.plugins.tooltip,
                        callbacks: {
                            label: (ctx) => ` ${ctx.parsed.y} kg`,
                        },
                    },
                },
                scales: {
                    ...baseOptions.scales,
                    y: {
                        ...baseOptions.scales.y,
                        ticks: {
                            ...baseOptions.scales.y.ticks,
                            callback: (val) => val + ' kg',
                        },
                    },
                },
            },
        });
    }

    /* ---------- Graphique 2 : Progression des répétitions (barres) ---------- */
    const ctxReps = document.getElementById('chartReps');
    if (ctxReps) {
        new Chart(ctxReps, {
            type: 'bar',
            data: {
                labels: CHART_DATA.labels,
                datasets: [{
                    label:           'Répétitions',
                    data:            CHART_DATA.reps,
                    backgroundColor: COLOR_SECONDARY,
                    borderColor:     'rgba(13, 202, 240, 1)',
                    borderWidth:     1,
                    borderRadius:    4,
                }],
            },
            options: {
                ...baseOptions,
                plugins: {
                    ...baseOptions.plugins,
                    tooltip: {
                        ...baseOptions.plugins.tooltip,
                        callbacks: {
                            label: (ctx) => ` ${ctx.parsed.y} répétitions`,
                        },
                    },
                },
            },
        });
    }

    /* ---------- Graphique 3 : Ressenti moyen (adhérent — sparkline) ---------- */
    const ctxFeeling = document.getElementById('chartFeeling');
    if (ctxFeeling && CHART_DATA.feelings) {
        new Chart(ctxFeeling, {
            type: 'line',
            data: {
                labels: CHART_DATA.labels,
                datasets: [{
                    label:           'Ressenti (1-5)',
                    data:            CHART_DATA.feelings,
                    borderColor:     'rgba(25, 135, 84, 0.9)',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    borderWidth:     2,
                    pointRadius:     3,
                    tension:         0.4,
                    fill:            true,
                }],
            },
            options: {
                ...baseOptions,
                scales: {
                    ...baseOptions.scales,
                    y: {
                        ...baseOptions.scales.y,
                        min: 1,
                        max: 5,
                        ticks: {
                            stepSize: 1,
                            callback: (val) => ['', '😫', '😓', '😐', '💪', '🔥'][val] || val,
                        },
                    },
                },
            },
        });
    }

} /* fin if CHART_DATA */
