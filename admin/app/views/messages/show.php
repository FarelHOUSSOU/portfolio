<?php
$typeLabels = [
    'site_web'    => 'Site web professionnel',
    'app_web'     => 'Application web',
    'saas'        => 'Solution SaaS',
    'ia'          => 'Intégration IA',
    'wordpress'   => 'Site WordPress',
    'maintenance' => 'Maintenance / Support',
    'autre'       => 'Autre',
];
$budgetLabels = [
    '<500'      => 'Moins de 500 €',
    '500-1000'  => '500 – 1 000 €',
    '1000-3000' => '1 000 – 3 000 €',
    '3000+'     => 'Plus de 3 000 €',
    'discuter'  => 'À discuter',
];
?>

<!-- Navigation -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;flex-wrap:wrap;gap:1rem;">
    <a href="<?= ADMIN_URL ?>/index.php?route=messages"
       style="display:inline-flex;align-items:center;gap:.5rem;font-size:.85rem;
              color:var(--text-muted);text-decoration:none;transition:color .15s;"
       onmouseover="this.style.color='var(--text-primary)'"
       onmouseout="this.style.color='var(--text-muted)'">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <line x1="19" y1="12" x2="5" y2="12"/>
            <polyline points="12 19 5 12 12 5"/>
        </svg>
        Retour aux messages
    </a>

    <div style="display:flex;align-items:center;gap:.625rem;">
        <span class="badge badge-<?= $this->e($message['statut']) ?>">
            <?= ucfirst($message['statut']) ?>
        </span>
        <span style="font-size:.78rem;color:var(--text-muted);">
            Reçu le <?= date('d/m/Y à H:i', strtotime($message['date_creation'])) ?>
        </span>
    </div>
</div>

<!-- Flash -->
<?php if (!empty($flash)): ?>
<div class="alert alert-<?= $this->e($flash['type']) ?>" data-auto-dismiss style="margin-bottom:1.5rem;">
    <span class="alert-icon">
        <?php if ($flash['type'] === 'success'): ?>
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        <?php else: ?>
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <?php endif; ?>
    </span>
    <span><?= $this->e($flash['message']) ?></span>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 300px;gap:1.5rem;align-items:start;">

    <!-- Colonne principale -->
    <div style="display:flex;flex-direction:column;gap:1.5rem;">

        <!-- Détail du message -->
        <div class="card">
            <div class="card-header">
                <div>
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.25rem;">
                        <div style="width:38px;height:38px;border-radius:50%;background:var(--accent-dim);
                                    border:1px solid var(--accent-border);display:flex;align-items:center;
                                    justify-content:center;font-size:.85rem;font-weight:700;color:var(--accent-light);">
                            <?= strtoupper(mb_substr($message['prenom'], 0, 1) . mb_substr($message['nom'], 0, 1)) ?>
                        </div>
                        <div>
                            <div style="font-family:'Space Grotesk',sans-serif;font-size:1.05rem;font-weight:700;color:var(--text-primary);">
                                <?= $this->e($message['prenom']) ?> <?= $this->e($message['nom']) ?>
                            </div>
                            <a href="mailto:<?= $this->e($message['email']) ?>"
                               style="font-size:.82rem;color:var(--accent-light);">
                                <?= $this->e($message['email']) ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Méta infos -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;padding-bottom:1.25rem;
                             border-bottom:1px solid var(--border);margin-bottom:1.25rem;">
                    <div>
                        <div style="font-size:.72rem;font-weight:600;color:var(--text-muted);
                                    text-transform:uppercase;letter-spacing:.5px;margin-bottom:.35rem;">
                            Type de projet
                        </div>
                        <div style="font-size:.875rem;color:var(--text-primary);">
                            <?= $typeLabels[$message['type_projet']] ?? $this->e($message['type_projet']) ?>
                        </div>
                    </div>
                    <div>
                        <div style="font-size:.72rem;font-weight:600;color:var(--text-muted);
                                    text-transform:uppercase;letter-spacing:.5px;margin-bottom:.35rem;">
                            Budget
                        </div>
                        <div style="font-size:.875rem;color:var(--text-primary);">
                            <?= !empty($message['budget'])
                                ? ($budgetLabels[$message['budget']] ?? $this->e($message['budget']))
                                : '<span style="color:var(--text-muted)">Non précisé</span>' ?>
                        </div>
                    </div>
                </div>

                <!-- Corps du message -->
                <div>
                    <div style="font-size:.72rem;font-weight:600;color:var(--text-muted);
                                text-transform:uppercase;letter-spacing:.5px;margin-bottom:.75rem;">
                        Message
                    </div>
                    <div style="font-size:.9rem;color:var(--text-secondary);line-height:1.75;
                                background:var(--bg-surface);border-radius:var(--r-md);
                                padding:1.25rem;border:1px solid var(--border);white-space:pre-wrap;">
                        <?= $this->e($message['message']) ?>
                    </div>
                </div>

                <!-- IP -->
                <?php if (!empty($message['ip'])): ?>
                <div style="margin-top:1rem;font-size:.75rem;color:var(--text-muted);">
                    IP : <?= $this->e($message['ip']) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Historique des réponses -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    Historique des réponses
                    <span style="background:var(--accent-dim);color:var(--accent-light);
                                 border-radius:9999px;font-size:.72rem;padding:.1rem .5rem;
                                 margin-left:.5rem;">
                        <?= count($reponses) ?>
                    </span>
                </span>
            </div>
            <div class="card-body">
                <?php if (empty($reponses)): ?>
                <div style="text-align:center;padding:2rem;color:var(--text-muted);font-size:.875rem;">
                    <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                         stroke-width="1.2" style="margin:0 auto .75rem;display:block;opacity:.5;">
                        <path d="M3 10h10a8 8 0 0 1 8 8v2M3 10l6 6M3 10l6-6"/>
                    </svg>
                    Aucune réponse envoyée pour ce message.
                </div>
                <?php else: ?>
                <div style="display:flex;flex-direction:column;gap:1rem;">
                    <?php foreach ($reponses as $i => $rep): ?>
                    <div style="position:relative;padding-left:1.5rem;">
                        <!-- Timeline dot -->
                        <div style="position:absolute;left:0;top:.35rem;width:8px;height:8px;
                                    border-radius:50%;background:var(--accent);
                                    box-shadow:0 0 6px var(--accent);"></div>
                        <?php if ($i < count($reponses) - 1): ?>
                        <div style="position:absolute;left:3px;top:1.1rem;bottom:-1.1rem;
                                    width:1px;background:var(--border);"></div>
                        <?php endif; ?>

                        <div style="background:var(--bg-surface);border:1px solid var(--border);
                                    border-radius:var(--r-md);padding:1rem;">
                            <div style="display:flex;align-items:center;justify-content:space-between;
                                        margin-bottom:.625rem;">
                                <span style="font-size:.82rem;font-weight:600;color:var(--text-primary);">
                                    <?= $this->e($rep['sujet']) ?>
                                </span>
                                <span style="font-size:.75rem;color:var(--text-muted);">
                                    <?= date('d/m/Y à H:i', strtotime($rep['date_reponse'])) ?>
                                </span>
                            </div>
                            <div style="font-size:.85rem;color:var(--text-secondary);
                                        line-height:1.65;white-space:pre-wrap;">
                                <?= $this->e($rep['contenu']) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Colonne latérale — Actions -->
    <div style="display:flex;flex-direction:column;gap:1rem;position:sticky;top:calc(var(--topbar-h) + 1.5rem);">

        <!-- Répondre -->
        <div class="card">
            <div class="card-body" style="display:flex;flex-direction:column;gap:.75rem;">
                <a href="<?= ADMIN_URL ?>/index.php?route=reply&id=<?= $message['id'] ?>"
                   class="btn btn-primary btn-block">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M3 10h10a8 8 0 0 1 8 8v2M3 10l6 6M3 10l6-6"/>
                    </svg>
                    Répondre par email
                </a>

                <?php if ($message['statut'] !== 'archive'): ?>
                <form method="POST"
                      action="<?= ADMIN_URL ?>/index.php?route=messages&action=archive">
                    <input type="hidden" name="csrf_token" value="<?= $this->e($csrf) ?>">
                    <input type="hidden" name="id"         value="<?= $message['id'] ?>">
                    <input type="hidden" name="from"       value="<?= $message['id'] ?>">
                    <button type="submit" class="btn btn-secondary btn-block"
                            data-confirm="Archiver ce message ?">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <polyline points="21 8 21 21 3 21 3 8"/>
                            <rect x="1" y="3" width="22" height="5"/>
                            <line x1="10" y1="12" x2="14" y2="12"/>
                        </svg>
                        Archiver
                    </button>
                </form>
                <?php endif; ?>

                <form method="POST"
                      action="<?= ADMIN_URL ?>/index.php?route=messages&action=delete">
                    <input type="hidden" name="csrf_token" value="<?= $this->e($csrf) ?>">
                    <input type="hidden" name="id"         value="<?= $message['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-block"
                            data-confirm="Supprimer définitivement ce message et toutes ses réponses ?">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                        </svg>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>

        <!-- Infos -->
        <div class="card">
            <div class="card-header"><span class="card-title">Informations</span></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:.75rem;">
                <?php
                $infos = [
                    ['label' => 'ID message',  'value' => '#' . $message['id']],
                    ['label' => 'Statut',      'value' => ucfirst($message['statut'])],
                    ['label' => 'Reçu le',     'value' => date('d/m/Y', strtotime($message['date_creation']))],
                    ['label' => 'À',           'value' => date('H:i', strtotime($message['date_creation']))],
                    ['label' => 'Réponses',    'value' => count($reponses)],
                ];
                foreach ($infos as $info): ?>
                <div style="display:flex;justify-content:space-between;align-items:center;
                             font-size:.8rem;padding-bottom:.625rem;border-bottom:1px solid var(--border);">
                    <span style="color:var(--text-muted);"><?= $info['label'] ?></span>
                    <span style="color:var(--text-primary);font-weight:500;"><?= $info['value'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

</div>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns:1fr 300px"] {
        grid-template-columns: 1fr !important;
    }
}
</style>
