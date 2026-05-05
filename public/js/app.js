/**
 * FitManager — app.js
 * Scripts globaux (Bootstrap tooltips, confirmations, upload preview…)
 */

document.addEventListener('DOMContentLoaded', () => {

  /* ----- Bootstrap tooltips partout ---- */
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new bootstrap.Tooltip(el);
  });

  /* ----- Confirmation avant suppression  */
  document.querySelectorAll('[data-confirm]').forEach(btn => {
    btn.addEventListener('click', e => {
      const msg = btn.dataset.confirm || 'Confirmer la suppression ?';
      if (!confirm(msg)) e.preventDefault();
    });
  });

  /* ----- Auto-dismiss alertes flash ------ */
  setTimeout(() => {
    document.querySelectorAll('.alert-dismissible.auto-dismiss').forEach(el => {
      bootstrap.Alert.getOrCreateInstance(el).close();
    });
  }, 4000);

  /* ----- Preview photo membre ----------- */
  const photoInput = document.getElementById('photo');
  const photoPreview = document.getElementById('photo-preview');
  if (photoInput && photoPreview) {
    photoInput.addEventListener('change', () => {
      const file = photoInput.files[0];
      if (!file) return;
      if (!file.type.startsWith('image/')) {
        alert('Veuillez sélectionner un fichier image.');
        photoInput.value = '';
        return;
      }
      const reader = new FileReader();
      reader.onload = e => { photoPreview.src = e.target.result; };
      reader.readAsDataURL(file);
    });
  }

  /* ----- Graphique dashboard membre ----- */
  const memberCanvas = document.getElementById('chartMemberProgress');
  if (memberCanvas && window.Chart) {
    const labels = JSON.parse(memberCanvas.dataset.labels || '[]');
    const values = JSON.parse(memberCanvas.dataset.values || '[]');
    const label  = memberCanvas.dataset.label || 'Poids (kg)';

    new Chart(memberCanvas, {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label,
          data: values,
          borderColor: '#0d6efd',
          backgroundColor: 'rgba(13,110,253,.1)',
          fill: true,
          tension: 0.35,
          pointRadius: 5,
          pointHoverRadius: 7,
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          tooltip: { mode: 'index', intersect: false }
        },
        scales: {
          y: { beginAtZero: false, grid: { color: '#f0f0f0' } },
          x: { grid: { display: false } }
        }
      }
    });
  }

  /* ----- Sélecteur de ressenti (émoji) -- */
  document.querySelectorAll('.feeling-group').forEach(group => {
    group.querySelectorAll('input[type="radio"]').forEach(radio => {
      radio.addEventListener('change', () => {
        group.querySelectorAll('span').forEach(s => s.style.transform = '');
        if (radio.checked) {
          const span = radio.nextElementSibling;
          if (span) span.style.transform = 'scale(1.3)';
        }
      });
      // init si valeur pré-cochée
      if (radio.checked) {
        const span = radio.nextElementSibling;
        if (span) span.style.transform = 'scale(1.3)';
      }
    });
  });

  /* ----- Champs poids désactivés si vérifié */
  const validatedInput = document.getElementById('is_validated');
  if (validatedInput) {
    const fields = document.querySelectorAll('.perf-field');
    fields.forEach(f => { f.disabled = validatedInput.value === '1'; });
  }

});
