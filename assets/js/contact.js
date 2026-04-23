/* ================================================================
   CONTACT.JS — Formulaire HOUSSOU Farel Portfolio
   ================================================================ */

document.addEventListener('DOMContentLoaded', () => {

  const form       = document.querySelector('.contact-form');
  const successBox = document.querySelector('.form-success');
  if (!form) return;

  // ── Validation client ──────────────────────────────────────────
  const validateField = (input) => {
    const group   = input.closest('.form-group');
    const errorEl = group?.querySelector('.field-error');
    let   message = '';

    if (input.required && !input.value.trim()) {
      message = 'Ce champ est requis.';
    } else if (input.type === 'email' && input.value) {
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
        message = 'Adresse email invalide.';
      }
    }

    if (group)   group.classList.toggle('has-error', !!message);
    if (errorEl) errorEl.textContent = message;
    return !message;
  };

  // Validation au blur et correction en temps réel
  form.querySelectorAll('.form-input').forEach(input => {
    input.addEventListener('blur',  () => validateField(input));
    input.addEventListener('input', () => {
      const group = input.closest('.form-group');
      if (group?.classList.contains('has-error')) validateField(input);
    });
  });

  // ── Affichage d'une erreur globale ─────────────────────────────
  const showGlobalError = (msg) => {
    let box = form.querySelector('.form-global-error');
    if (!box) {
      box = document.createElement('div');
      box.className = 'form-global-error';
      box.style.cssText = [
        'background:rgba(239,68,68,.1)',
        'border:1px solid rgba(239,68,68,.25)',
        'border-radius:10px',
        'padding:.875rem 1rem',
        'font-size:.875rem',
        'color:#FCA5A5',
        'margin-bottom:1.25rem',
        'display:flex',
        'align-items:center',
        'gap:.6rem',
      ].join(';');
      form.prepend(box);
    }
    box.innerHTML = `<svg width="16" height="16" fill="none" viewBox="0 0 24 24"
      stroke="currentColor" stroke-width="2" style="flex-shrink:0">
      <circle cx="12" cy="12" r="10"/>
      <line x1="12" y1="8" x2="12" y2="12"/>
      <line x1="12" y1="16" x2="12.01" y2="16"/>
    </svg><span>${msg}</span>`;
    box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  };

  const clearGlobalError = () => {
    form.querySelector('.form-global-error')?.remove();
  };

  // Applique les erreurs serveur champ par champ
  const applyServerErrors = (errors) => {
    Object.entries(errors).forEach(([name, msg]) => {
      const input = form.querySelector(`[name="${name}"]`);
      if (!input) return;
      const group   = input.closest('.form-group');
      const errorEl = group?.querySelector('.field-error');
      if (group)   group.classList.add('has-error');
      if (errorEl) errorEl.textContent = msg;
    });
    const firstError = form.querySelector('.form-group.has-error .form-input');
    firstError?.focus();
  };

  // ── Soumission ─────────────────────────────────────────────────
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearGlobalError();

    // Validation client d'abord
    const inputs = Array.from(form.querySelectorAll('.form-input'));
    const valid  = inputs.map(validateField).every(Boolean);
    if (!valid) {
      form.querySelector('.form-group.has-error .form-input')?.focus();
      return;
    }

    const submitBtn = form.querySelector('.form-submit');
    const btnLabel  = submitBtn?.querySelector('.btn-label');
    const btnIcon   = submitBtn?.querySelector('i');

    const setLoading = (loading) => {
      if (submitBtn) submitBtn.disabled = loading;
      if (btnLabel)  btnLabel.textContent = loading ? 'Envoi en cours…' : 'Envoyer le message';
      if (btnIcon)   btnIcon.style.opacity = loading ? '0' : '1';
    };

    setLoading(true);

    try {
      const response = await fetch('contact-handler.php', {
        method: 'POST',
        body:   new FormData(form),
      });

      let data;
      try {
        data = await response.json();
      } catch {
        throw new Error('Réponse invalide du serveur.');
      }

      if (!data.success) {
        setLoading(false);
        if (data.errors && typeof data.errors === 'object') {
          applyServerErrors(data.errors);
        } else {
          showGlobalError(data.message || 'Une erreur est survenue. Veuillez réessayer.');
        }
        return;
      }

      // ── Succès ──────────────────────────────────────────────────
      form.style.transition = 'opacity 0.3s ease';
      form.style.opacity    = '0';
      setTimeout(() => {
        form.style.display = 'none';
        if (successBox) {
          successBox.classList.remove('d-none');
          successBox.style.animation = 'fade-in-up 0.5s ease forwards';
        }
      }, 320);

    } catch (err) {
      setLoading(false);
      showGlobalError('Impossible de joindre le serveur. Vérifiez votre connexion ou contactez-moi directement par email.');
    }
  });

});
