<?php
$labels = ['nouveau' => 'Nouveaux', 'lu' => 'Lus', 'repondu' => 'Répondus', 'archive' => 'Archivés'];
$icons  = [
    'total'   => ['color' => '#3DA5FF', 'bg' => 'rgba(61,165,255,.12)'],
    'nouveau' => ['color' => '#2F6BFF', 'bg' => 'rgba(47,107,255,.12)'],
    'lu'      => ['color' => '#6B7A9F', 'bg' => 'rgba(107,122,159,.12)'],
    'repondu' => ['color' => '#22C55E', 'bg' => 'rgba(34,197,94,.12)'],
    'archive' => ['color' => '#F59E0B', 'bg' => 'rgba(245,158,11,.12)'],
];
?>

<div class="page-header">
    <h1>Tableau de bord</h1>
    <p>Bienvenue, <?= htmlspecialchars($_SESSION['admin_nom'] ?? 'Admin') ?> — voici l'état de vos messages.</p>
</div>

<!-- Statistiques -->
<div class="stats-grid">

    <!-- Total -->
    <div class="stat-card">
        <div class="stat-icon" style="background:<?= $icons['total']['bg'] ?>;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="<?= $icons['total']['color'] ?>" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
        </div>
        <div class="stat-value" style="color:<?= $icons['total']['color'] ?>"><?= $stats['total'] ?></div>
        <div class="stat-label">Total messages</div>
    </div>

    <!-- Nouveaux -->
    <div class="stat-card">
        <div class="stat-icon" style="background:<?= $icons['nouveau']['bg'] ?>;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="<?= $icons['nouveau']['color'] ?>" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
        </div>
        <div class="stat-value" style="color:<?= $icons['nouveau']['color'] ?>"><?= $stats['nouveau'] ?></div>
        <div class="stat-label">Nouveaux</div>
    </div>

    <!-- Lus -->
    <div class="stat-card">
        <div class="stat-icon" style="background:<?= $icons['lu']['bg'] ?>;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="<?= $icons['lu']['color'] ?>" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        </div>
        <div class="stat-value" style="color:<?= $icons['lu']['color'] ?>"><?= $stats['lu'] ?></div>
        <div class="stat-label">Lus</div>
    </div>

    <!-- Répondus -->
    <div class="stat-card">
        <div class="stat-icon" style="background:<?= $icons['repondu']['bg'] ?>;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="<?= $icons['repondu']['color'] ?>" stroke-width="2">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>
        <div class="stat-value" style="color:<?= $icons['repondu']['color'] ?>"><?= $stats['repondu'] ?></div>
        <div class="stat-label">Répondus</div>
    </div>

    <!-- Archivés -->
    <div class="stat-card">
        <div class="stat-icon" style="background:<?= $icons['archive']['bg'] ?>;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="<?= $icons['archive']['color'] ?>" stroke-width="2">
                <polyline points="21 8 21 21 3 21 3 8"/>
                <rect x="1" y="3" width="22" height="5"/>
                <line x1="10" y1="12" x2="14" y2="12"/>
            </svg>
        </div>
        <div class="stat-value" style="color:<?= $icons['archive']['color'] ?>"><?= $stats['archive'] ?></div>
        <div class="stat-label">Archivés</div>
    </div>

</div>

<!-- Accès rapide -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Accès rapide</span>
    </div>
    <div class="card-body" style="display:flex;gap:1rem;flex-wrap:wrap;">
        <a href="<?= ADMIN_URL ?>/index.php?route=messages" class="btn btn-primary">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            Voir les messages
            <?php if ($stats['nouveau'] > 0): ?>
                <span style="background:rgba(255,255,255,.2);border-radius:9999px;padding:.1rem .45rem;font-size:.75rem;">
                    <?= $stats['nouveau'] ?> nouveaux
                </span>
            <?php endif; ?>
        </a>
        <a href="<?= APP_URL ?>" target="_blank" class="btn btn-secondary">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                <polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
            </svg>
            Voir le portfolio
        </a>
    </div>
</div>
