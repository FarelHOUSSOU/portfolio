<div class="auth-wrapper">

    <!-- Brand -->
    <div class="auth-brand">
        <div style="margin-bottom:0.75rem;">
            <span class="auth-brand-dot"></span>
            <span class="auth-brand-name">Farel HOUSSOU</span>
        </div>
        <div class="auth-brand-sub">Espace Administrateur</div>
    </div>

    <!-- Card -->
    <div class="auth-card">
        <h1 class="auth-card-title">Connexion</h1>
        <p class="auth-card-sub">Accédez à votre tableau de bord</p>

        <!-- Flash message -->
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>" data-auto-dismiss>
                <span class="alert-icon">
                    <?php if ($flash['type'] === 'error'): ?>
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    <?php else: ?>
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    <?php endif; ?>
                </span>
                <span><?= htmlspecialchars($flash['message']) ?></span>
            </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <form method="POST"
              action="<?= ADMIN_URL ?>/index.php?route=login"
              data-loading
              novalidate>

            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

            <div class="form-group">
                <label for="email" class="form-label">Adresse email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-input"
                    placeholder="admin@example.com"
                    autocomplete="email"
                    required
                    autofocus>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Mot de passe</label>
                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="••••••••••••"
                        autocomplete="current-password"
                        required>
                    <button type="button" class="input-eye" aria-label="Afficher / masquer">
                        <!-- Oeil ouvert -->
                        <svg class="eye-open" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <!-- Oeil barré -->
                        <svg class="eye-closed hidden" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div style="margin-top:1.75rem;">
                <button type="submit"
                        class="btn btn-primary btn-block"
                        data-loading="Connexion en cours...">
                    Se connecter
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </button>
            </div>

        </form>
    </div>

    <!-- Footer discret -->
    <p style="text-align:center; margin-top:1.5rem; font-size:0.78rem; color:var(--text-muted);">
        Accès réservé — <a href="<?= APP_URL ?>" style="color:var(--text-muted); border-bottom:1px solid rgba(255,255,255,.1);">Retour au portfolio</a>
    </p>

</div>

<style>
.hidden { display: none; }
</style>
