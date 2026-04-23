<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — Admin' : 'Administration — Portfolio' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= ADMIN_URL ?>/assets/css/admin.css">
</head>
<body>

<?php
$currentRoute = $_GET['route'] ?? '';
$adminNom     = $_SESSION['admin_nom'] ?? 'Admin';
$initiales    = strtoupper(mb_substr($adminNom, 0, 1));
?>

<div class="admin-layout">

    <!-- ── Overlay mobile ── -->
    <div id="sidebarOverlay" style="
        display:none; position:fixed; inset:0; background:rgba(0,0,0,.5);
        z-index:99; backdrop-filter:blur(2px);"
        onclick="this.style.display='none'; document.querySelector('.sidebar').classList.remove('open');">
    </div>

    <!-- ── Sidebar ── -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="sidebar-brand-dot"></span>
            <div>
                <div class="sidebar-brand-name"><?= htmlspecialchars(ADMIN_NAME) ?></div>
                <div class="sidebar-brand-sub">Administration</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Navigation</div>

            <a href="<?= ADMIN_URL ?>/index.php?route=dashboard"
               class="nav-item <?= $currentRoute === 'dashboard' ? 'active' : '' ?>">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                Tableau de bord
            </a>

            <a href="<?= ADMIN_URL ?>/index.php?route=messages"
               class="nav-item <?= $currentRoute === 'messages' ? 'active' : '' ?>">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                Messages
                <?php if (!empty($stats['nouveau']) && $stats['nouveau'] > 0): ?>
                    <span class="nav-badge"><?= (int)$stats['nouveau'] ?></span>
                <?php endif; ?>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-admin">
                <div class="sidebar-admin-avatar"><?= $initiales ?></div>
                <div>
                    <div class="sidebar-admin-name"><?= htmlspecialchars($adminNom) ?></div>
                    <div class="sidebar-admin-role">Administrateur</div>
                </div>
            </div>
            <a href="<?= ADMIN_URL ?>/index.php?route=logout"
               class="nav-item"
               data-confirm="Se déconnecter ?">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Déconnexion
            </a>
        </div>
    </aside>

    <!-- ── Contenu principal ── -->
    <div class="main-wrapper">

        <!-- Topbar -->
        <header class="topbar">
            <div class="flex items-center gap-2">
                <!-- Hamburger mobile -->
                <button id="menuToggle" style="
                    display:none; background:none; border:none; cursor:pointer;
                    color:var(--text-secondary); padding:0.25rem;"
                    aria-label="Menu">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <div class="topbar-breadcrumb">
                    <span>Portfolio</span>
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                    <span><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Administration' ?></span>
                </div>
            </div>
            <div class="topbar-actions">
                <a href="<?= APP_URL ?>" target="_blank" class="topbar-logout" title="Voir le portfolio">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                        <polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                    Portfolio
                </a>
                <a href="<?= ADMIN_URL ?>/index.php?route=logout"
                   class="topbar-logout"
                   data-confirm="Se déconnecter ?">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Déconnexion
                </a>
            </div>
        </header>

        <!-- Contenu de la page -->
        <main class="page-content">
            <?= $content ?>
        </main>

    </div><!-- /.main-wrapper -->
</div><!-- /.admin-layout -->

<style>
@media (max-width: 900px) {
    #menuToggle { display:flex !important; }
    #sidebarOverlay.active { display:block !important; }
}
</style>

<script src="<?= ADMIN_URL ?>/assets/js/admin.js"></script>
</body>
</html>
