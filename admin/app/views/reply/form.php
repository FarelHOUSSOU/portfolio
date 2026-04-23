<?php
$budgetLabels = [
    '<500'      => 'Moins de 500 €',
    '500-1000'  => '500 – 1 000 €',
    '1000-3000' => '1 000 – 3 000 €',
    '3000+'     => 'Plus de 3 000 €',
    'discuter'  => 'À discuter',
];
?>

<!-- Navigation -->
<div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.75rem;">
    <a href="<?= ADMIN_URL ?>/index.php?route=messages&action=show&id=<?= $message['id'] ?>"
       style="display:inline-flex;align-items:center;gap:.5rem;font-size:.85rem;
              color:var(--text-muted);text-decoration:none;transition:color .15s;"
       onmouseover="this.style.color='var(--text-primary)'"
       onmouseout="this.style.color='var(--text-muted)'">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <line x1="19" y1="12" x2="5" y2="12"/>
            <polyline points="12 19 5 12 12 5"/>
        </svg>
        Retour au message
    </a>
    <span style="color:var(--border-strong);">/</span>
    <span style="font-size:.85rem;color:var(--text-secondary);">Rédiger une réponse</span>
</div>

<!-- Flash -->
<?php if (!empty($flash)): ?>
<div class="alert alert-<?= $this->e($flash['type']) ?>" data-auto-dismiss style="margin-bottom:1.5rem;">
    <span class="alert-icon">
        <?php if ($flash['type'] === 'error'): ?>
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
        <?php endif; ?>
    </span>
    <span><?= $this->e($flash['message']) ?></span>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start;">

    <!-- Formulaire de réponse -->
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Rédiger la réponse</div>
                <div style="font-size:.78rem;color:var(--text-muted);margin-top:.2rem;">
                    Destinataire :
                    <strong style="color:var(--accent-light);">
                        <?= $this->e($message['prenom']) ?> <?= $this->e($message['nom']) ?>
                    </strong>
                    &lt;<?= $this->e($message['email']) ?>&gt;
                </div>
            </div>
        </div>

        <div class="card-body">
            <form method="POST"
                  action="<?= ADMIN_URL ?>/index.php?route=reply&action=send"
                  data-loading>

                <input type="hidden" name="csrf_token"  value="<?= $this->e($csrf) ?>">
                <input type="hidden" name="contact_id"  value="<?= $message['id'] ?>">

                <!-- Sujet -->
                <div class="form-group" style="margin-bottom:1.25rem;">
                    <label class="form-label" for="sujet">
                        Sujet
                        <span style="color:var(--danger);margin-left:2px;">*</span>
                    </label>
                    <input type="text"
                           id="sujet"
                           name="sujet"
                           class="form-input"
                           value="<?= $this->e($sujetDefaut) ?>"
                           placeholder="Objet de votre réponse"
                           required
                           maxlength="255">
                </div>

                <!-- Corps de la réponse -->
                <div class="form-group" style="margin-bottom:1.75rem;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.5rem;">
                        <label class="form-label" for="contenu" style="margin:0;">
                            Votre réponse
                            <span style="color:var(--danger);margin-left:2px;">*</span>
                        </label>
                        <span id="charCount" style="font-size:.72rem;color:var(--text-muted);">0 caractères</span>
                    </div>
                    <textarea id="contenu"
                              name="contenu"
                              class="form-input"
                              rows="12"
                              placeholder="Rédigez votre réponse ici…&#10;&#10;Bonjour [Prénom],&#10;&#10;Suite à votre demande concernant…"
                              required
                              minlength="10"></textarea>
                    <div style="margin-top:.5rem;font-size:.75rem;color:var(--text-muted);">
                        Le contenu sera envoyé tel quel à l'adresse email du contact.
                    </div>
                </div>

                <!-- Aperçu email -->
                <div style="background:var(--bg-surface);border:1px solid var(--border);
                             border-radius:var(--r-md);padding:1rem;margin-bottom:1.75rem;">
                    <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.75rem;">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"
                             stroke="var(--text-muted)" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        <span style="font-size:.78rem;color:var(--text-muted);font-weight:500;">
                            Aperçu de l'envoi
                        </span>
                    </div>
                    <div style="font-size:.8rem;color:var(--text-secondary);display:flex;flex-direction:column;gap:.4rem;">
                        <div>
                            <span style="color:var(--text-muted);min-width:60px;display:inline-block;">De :</span>
                            <strong><?= $this->e(SMTP_FROM_NAME) ?></strong>
                            &lt;<?= $this->e(SMTP_FROM_EMAIL) ?>&gt;
                        </div>
                        <div>
                            <span style="color:var(--text-muted);min-width:60px;display:inline-block;">À :</span>
                            <strong><?= $this->e($message['prenom']) ?> <?= $this->e($message['nom']) ?></strong>
                            &lt;<?= $this->e($message['email']) ?>&gt;
                        </div>
                        <div>
                            <span style="color:var(--text-muted);min-width:60px;display:inline-block;">Objet :</span>
                            <span id="previewSubject"><?= $this->e($sujetDefaut) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Boutons -->
                <div style="display:flex;align-items:center;gap:.875rem;">
                    <button type="submit"
                            class="btn btn-primary"
                            data-loading="Envoi en cours…">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13"/>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                        </svg>
                        Envoyer la réponse
                    </button>
                    <a href="<?= ADMIN_URL ?>/index.php?route=messages&action=show&id=<?= $message['id'] ?>"
                       class="btn btn-secondary">
                        Annuler
                    </a>
                </div>

            </form>
        </div>
    </div>

    <!-- Panneau contexte -->
    <div style="display:flex;flex-direction:column;gap:1rem;position:sticky;top:calc(var(--topbar-h) + 1.5rem);">

        <!-- Message original -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Message original</span>
            </div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:.875rem;">

                <div style="display:flex;align-items:center;gap:.625rem;">
                    <div style="width:34px;height:34px;border-radius:50%;background:var(--accent-dim);
                                border:1px solid var(--accent-border);display:flex;align-items:center;
                                justify-content:center;font-size:.8rem;font-weight:700;
                                color:var(--accent-light);flex-shrink:0;">
                        <?= strtoupper(mb_substr($message['prenom'], 0, 1) . mb_substr($message['nom'], 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-size:.875rem;font-weight:600;color:var(--text-primary);">
                            <?= $this->e($message['prenom']) ?> <?= $this->e($message['nom']) ?>
                        </div>
                        <div style="font-size:.75rem;color:var(--text-muted);">
                            <?= date('d/m/Y à H:i', strtotime($message['date_creation'])) ?>
                        </div>
                    </div>
                </div>

                <div style="font-size:.78rem;display:flex;flex-direction:column;gap:.4rem;">
                    <div style="display:flex;gap:.5rem;">
                        <span style="color:var(--text-muted);min-width:70px;">Projet</span>
                        <span style="color:var(--text-secondary);"><?= $this->e($typeLabel) ?></span>
                    </div>
                    <?php if (!empty($message['budget'])): ?>
                    <div style="display:flex;gap:.5rem;">
                        <span style="color:var(--text-muted);min-width:70px;">Budget</span>
                        <span style="color:var(--text-secondary);">
                            <?= $budgetLabels[$message['budget']] ?? $this->e($message['budget']) ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>

                <div style="background:var(--bg-surface);border-radius:var(--r-md);
                             border:1px solid var(--border);padding:.875rem;
                             font-size:.8rem;color:var(--text-secondary);line-height:1.65;
                             max-height:180px;overflow-y:auto;">
                    <?= $this->e($message['message']) ?>
                </div>

                <span class="badge badge-<?= $this->e($message['statut']) ?>" style="align-self:flex-start;">
                    <?= ucfirst($message['statut']) ?>
                </span>

            </div>
        </div>

        <!-- Info envoi -->
        <div class="card">
            <div class="card-body" style="display:flex;flex-direction:column;gap:.625rem;">
                <div style="display:flex;align-items:flex-start;gap:.625rem;font-size:.8rem;color:var(--text-secondary);">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24"
                         stroke="var(--accent-light)" stroke-width="2" style="flex-shrink:0;margin-top:1px;">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    L'email sera envoyé via <strong style="color:var(--text-primary);">SMTP</strong>
                    et la réponse sera enregistrée dans la base de données.
                </div>
                <div style="display:flex;align-items:flex-start;gap:.625rem;font-size:.8rem;color:var(--text-secondary);">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24"
                         stroke="var(--success)" stroke-width="2" style="flex-shrink:0;margin-top:1px;">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    Le statut du message passera automatiquement en
                    <span class="badge badge-repondu" style="font-size:.7rem;padding:.1rem .4rem;">répondu</span>
                </div>
            </div>
        </div>

    </div>

</div>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns:1fr 340px"] {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const textarea      = document.getElementById('contenu');
    const charCount     = document.getElementById('charCount');
    const sujetInput    = document.getElementById('sujet');
    const previewSubject = document.getElementById('previewSubject');

    // Compteur de caractères
    if (textarea && charCount) {
        const update = () => {
            const n = textarea.value.length;
            charCount.textContent = n.toLocaleString('fr') + ' caractère' + (n > 1 ? 's' : '');
            charCount.style.color = n < 10 ? 'var(--danger)' : 'var(--text-muted)';
        };
        textarea.addEventListener('input', update);
        update();
    }

    // Prévisualisation du sujet
    if (sujetInput && previewSubject) {
        sujetInput.addEventListener('input', () => {
            previewSubject.textContent = sujetInput.value || '(sans objet)';
        });
    }
});
</script>
