/* ============================================================
   ADMIN — Scripts
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

    // ── Toggle visibilité mot de passe ──────────────────────
    document.querySelectorAll('.input-eye').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.closest('.input-wrapper').querySelector('input');
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.querySelector('.eye-open').classList.toggle('hidden', !isPassword);
            btn.querySelector('.eye-closed').classList.toggle('hidden', isPassword);
        });
    });

    // ── Sidebar mobile ──────────────────────────────────────
    const menuToggle = document.getElementById('menuToggle');
    const sidebar    = document.querySelector('.sidebar');
    const overlay    = document.getElementById('sidebarOverlay');

    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay?.classList.toggle('active');
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    }

    // ── Auto-dismiss des alertes après 5s ───────────────────
    document.querySelectorAll('.alert[data-auto-dismiss]').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.4s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 400);
        }, 5000);
    });

    // ── Confirmation avant actions destructives ─────────────
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', e => {
            const msg = el.dataset.confirm || 'Confirmer cette action ?';
            if (!confirm(msg)) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });

    // ── Bouton de soumission — état chargement ───────────────
    document.querySelectorAll('form[data-loading]').forEach(form => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                const original = btn.innerHTML;
                btn.innerHTML = '<span class="spinner"></span> ' + (btn.dataset.loading || 'Envoi...');
                // Réactivation de secours au bout de 10s
                setTimeout(() => { btn.disabled = false; btn.innerHTML = original; }, 10000);
            }
        });
    });

});
