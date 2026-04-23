<?php
$typeLabels = [
    'site_web'    => 'Site web',
    'app_web'     => 'Application web',
    'saas'        => 'Solution SaaS',
    'ia'          => 'Intégration IA',
    'wordpress'   => 'WordPress',
    'maintenance' => 'Maintenance',
    'autre'       => 'Autre',
];

$budgetLabels = [
    '<500'      => '< 500 €',
    '500-1000'  => '500 – 1 000 €',
    '1000-3000' => '1 000 – 3 000 €',
    '3000+'     => '> 3 000 €',
    'discuter'  => 'À discuter',
];

function fmtDate(string $d): string {
    return date('d/m/Y', strtotime($d));
}
function fmtHeure(string $d): string {
    return date('H:i', strtotime($d));
}
?>

<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
    <div>
        <h1>Messages</h1>
        <p>Gérez les demandes de contact de vos visiteurs.</p>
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

<!-- Tabs de filtrage -->
<div style="display:flex;gap:.375rem;flex-wrap:wrap;margin-bottom:1.5rem;background:var(--bg-elevated);border:1px solid var(--border);border-radius:var(--r-lg);padding:.5rem;">
    <?php
    $tabs = [
        ''        => ['label' => 'Tous',      'count' => $stats['total']],
        'nouveau' => ['label' => 'Nouveaux',  'count' => $stats['nouveau']],
        'lu'      => ['label' => 'Lus',       'count' => $stats['lu']],
        'repondu' => ['label' => 'Répondus',  'count' => $stats['repondu']],
        'archive' => ['label' => 'Archivés',  'count' => $stats['archive']],
    ];
    foreach ($tabs as $val => $tab):
        $active = ($statut === $val);
        $url    = ADMIN_URL . '/index.php?route=messages' . ($val ? '&statut=' . $val : '');
    ?>
    <a href="<?= $url ?>" style="
        display:inline-flex;align-items:center;gap:.5rem;
        padding:.45rem .875rem;border-radius:var(--r-md);font-size:.82rem;font-weight:500;
        text-decoration:none;transition:all .15s ease;white-space:nowrap;
        <?= $active
            ? 'background:var(--accent-dim);color:var(--accent-light);border:1px solid var(--accent-border);'
            : 'color:var(--text-muted);border:1px solid transparent;' ?>
    ">
        <?= $tab['label'] ?>
        <span style="
            background:<?= $active ? 'var(--accent)' : 'var(--bg-surface)' ?>;
            color:<?= $active ? '#fff' : 'var(--text-muted)' ?>;
            font-size:.7rem;font-weight:700;padding:.05rem .4rem;border-radius:9999px;min-width:18px;text-align:center;">
            <?= $tab['count'] ?>
        </span>
    </a>
    <?php endforeach; ?>
</div>

<!-- Barre de recherche -->
<form method="GET" action="<?= ADMIN_URL ?>/index.php" style="margin-bottom:1.5rem;">
    <input type="hidden" name="route" value="messages">
    <div style="position:relative;max-width:400px;">
        <svg style="position:absolute;left:.875rem;top:50%;transform:translateY(-50%);color:var(--text-muted);"
             width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" name="q" value="<?= $this->e($search ?? '') ?>"
               placeholder="Rechercher par nom, email, message…"
               style="width:100%;background:var(--bg-elevated);border:1px solid var(--border-strong);
                      border-radius:var(--r-md);color:var(--text-primary);font-size:.875rem;
                      padding:.65rem .875rem .65rem 2.5rem;outline:none;transition:border-color .15s ease;"
               onfocus="this.style.borderColor='var(--accent)'"
               onblur="this.style.borderColor='var(--border-strong)'">
        <?php if (!empty($search)): ?>
        <a href="<?= ADMIN_URL ?>/index.php?route=messages"
           style="position:absolute;right:.875rem;top:50%;transform:translateY(-50%);color:var(--text-muted);text-decoration:none;font-size:1rem;">×</a>
        <?php endif; ?>
    </div>
</form>

<!-- Tableau -->
<div class="card">
    <?php if (empty($messages)): ?>
    <div style="padding:4rem 2rem;text-align:center;">
        <svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="var(--text-muted)" stroke-width="1.2" style="margin:0 auto 1rem;">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <p style="color:var(--text-muted);font-size:.9rem;">
            <?= !empty($search) ? 'Aucun résultat pour "' . $this->e($search) . '".' : 'Aucun message pour le moment.' ?>
        </p>
    </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Expéditeur</th>
                    <th>Email</th>
                    <th>Type de projet</th>
                    <th>Budget</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($messages as $msg): ?>
                <tr style="<?= $msg['statut'] === 'nouveau' ? 'background:rgba(47,107,255,.03);' : '' ?>">

                    <!-- Date -->
                    <td style="white-space:nowrap;">
                        <div style="font-size:.82rem;color:var(--text-primary);font-weight:500;"><?= fmtDate($msg['date_creation']) ?></div>
                        <div style="font-size:.75rem;color:var(--text-muted);"><?= fmtHeure($msg['date_creation']) ?></div>
                    </td>

                    <!-- Expéditeur -->
                    <td>
                        <div style="display:flex;align-items:center;gap:.625rem;">
                            <div style="width:30px;height:30px;border-radius:50%;background:var(--accent-dim);
                                        border:1px solid var(--accent-border);display:flex;align-items:center;
                                        justify-content:center;font-size:.72rem;font-weight:700;
                                        color:var(--accent-light);flex-shrink:0;">
                                <?= strtoupper(mb_substr($msg['prenom'], 0, 1) . mb_substr($msg['nom'], 0, 1)) ?>
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:.875rem;color:var(--text-primary);">
                                    <?= $this->e($msg['prenom']) ?> <?= $this->e($msg['nom']) ?>
                                </div>
                            </div>
                        </div>
                    </td>

                    <!-- Email -->
                    <td>
                        <a href="mailto:<?= $this->e($msg['email']) ?>"
                           style="color:var(--accent-light);font-size:.8rem;">
                            <?= $this->e($msg['email']) ?>
                        </a>
                    </td>

                    <!-- Type -->
                    <td>
                        <span style="font-size:.8rem;color:var(--text-secondary);">
                            <?= $typeLabels[$msg['type_projet']] ?? $this->e($msg['type_projet']) ?>
                        </span>
                    </td>

                    <!-- Budget -->
                    <td>
                        <span style="font-size:.8rem;color:var(--text-muted);">
                            <?= !empty($msg['budget']) ? ($budgetLabels[$msg['budget']] ?? $this->e($msg['budget'])) : '—' ?>
                        </span>
                    </td>

                    <!-- Statut -->
                    <td>
                        <span class="badge badge-<?= $this->e($msg['statut']) ?>">
                            <?= ucfirst($msg['statut']) ?>
                        </span>
                    </td>

                    <!-- Actions -->
                    <td>
                        <div class="td-actions">
                            <a href="<?= ADMIN_URL ?>/index.php?route=messages&action=show&id=<?= $msg['id'] ?>"
                               title="Voir le message"
                               style="display:inline-flex;align-items:center;justify-content:center;
                                      width:30px;height:30px;border-radius:var(--r-sm);
                                      background:var(--accent-dim);color:var(--accent-light);
                                      transition:background .15s;">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </a>

                            <?php if ($msg['statut'] !== 'archive'): ?>
                            <form method="POST"
                                  action="<?= ADMIN_URL ?>/index.php?route=messages&action=archive"
                                  style="display:inline;">
                                <input type="hidden" name="csrf_token" value="<?= $this->e($csrf) ?>">
                                <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                <button type="submit" title="Archiver"
                                        data-confirm="Archiver ce message ?"
                                        style="display:inline-flex;align-items:center;justify-content:center;
                                               width:30px;height:30px;border-radius:var(--r-sm);border:none;
                                               background:rgba(245,158,11,.1);color:#F59E0B;cursor:pointer;
                                               transition:background .15s;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <polyline points="21 8 21 21 3 21 3 8"/>
                                        <rect x="1" y="3" width="22" height="5"/>
                                        <line x1="10" y1="12" x2="14" y2="12"/>
                                    </svg>
                                </button>
                            </form>
                            <?php endif; ?>

                            <form method="POST"
                                  action="<?= ADMIN_URL ?>/index.php?route=messages&action=delete"
                                  style="display:inline;">
                                <input type="hidden" name="csrf_token" value="<?= $this->e($csrf) ?>">
                                <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                <button type="submit" title="Supprimer"
                                        data-confirm="Supprimer définitivement ce message et ses réponses ?"
                                        style="display:inline-flex;align-items:center;justify-content:center;
                                               width:30px;height:30px;border-radius:var(--r-sm);border:none;
                                               background:var(--danger-bg);color:var(--danger);cursor:pointer;
                                               transition:background .15s;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                        <path d="M10 11v6M14 11v6"/>
                                        <path d="M9 6V4h6v2"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>

                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div style="padding:.75rem 1rem;border-top:1px solid var(--border);
                font-size:.78rem;color:var(--text-muted);text-align:right;">
        <?= count($messages) ?> message<?= count($messages) > 1 ? 's' : '' ?> affiché<?= count($messages) > 1 ? 's' : '' ?>
    </div>
    <?php endif; ?>
</div>
