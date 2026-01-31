<?php
// Logique autonome pour récupérer le nombre de commandes en attente
$pendingCount = 0;
if (class_exists('Order')) {
    try {
        $tempOrder = new Order();
        if(method_exists($tempOrder, 'countByStatus')) {
            $pendingCount = $tempOrder->countByStatus('pending');
        }
    } catch (Exception $e) {}
}

// Fonction helper pour vérifier si un lien est actif
function isActive($path) {
    $uri = $_SERVER['REQUEST_URI'];
    if ($path === '/admin' || $path === '/admin/dashboard') {
        return ($uri === '/admin' || $uri === '/admin/dashboard') ? 'active' : '';
    }
    return strpos($uri, $path) === 0 ? 'active' : '';
}
?>

<!-- STYLE SPÉCIFIQUE SIDEBAR (Intégré pour garantir le rendu immédiat) -->
<style>
    .admin-sidebar {
        width: 260px;
        background: #1e293b; /* Bleu nuit moderne (Slate 800) */
        color: #94a3b8;      /* Texte gris clair (Slate 400) */
        position: fixed;
        top: 0; left: 0; height: 100vh;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        box-shadow: 4px 0 24px rgba(0,0,0,0.1);
        font-family: 'Inter', 'Segoe UI', sans-serif;
        transition: transform 0.3s ease;
    }

    /* Header Logo */
    .sidebar-header {
        height: 70px;
        display: flex;
        align-items: center;
        padding: 0 24px;
        background: #0f172a; /* Slate 900 */
        border-bottom: 1px solid #334155;
    }
    .sidebar-brand {
        font-size: 1.25rem;
        font-weight: 700;
        color: #fff;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Navigation */
    .sidebar-nav {
        flex: 1;
        overflow-y: auto;
        padding: 20px 0;
    }
    
    /* Scrollbar personnalisée */
    .sidebar-nav::-webkit-scrollbar { width: 5px; }
    .sidebar-nav::-webkit-scrollbar-track { background: #1e293b; }
    .sidebar-nav::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }

    /* Sections */
    .menu-section {
        padding: 24px 24px 8px;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        font-weight: 700;
        color: #64748b; /* Slate 500 */
    }

    /* Liens */
    .menu-item { list-style: none; }
    .menu-link {
        display: flex;
        align-items: center;
        padding: 12px 24px;
        color: #94a3b8;
        text-decoration: none;
        transition: all 0.2s;
        border-left: 3px solid transparent;
        font-weight: 500;
        font-size: 0.95rem;
    }
    
    .menu-link:hover {
        background: rgba(255,255,255,0.05);
        color: #f1f5f9;
        text-decoration: none;
    }

    .menu-link.active {
        background: rgba(56, 189, 248, 0.1); /* Fond bleu très léger */
        color: #38bdf8; /* Bleu ciel */
        border-left-color: #38bdf8;
    }

    .menu-icon {
        width: 24px;
        font-size: 1.1rem;
        margin-right: 12px;
        text-align: center;
        opacity: 0.8;
    }
    .menu-link.active .menu-icon { opacity: 1; }

    /* Sous-menu */
    .submenu {
        list-style: none;
        padding: 5px 0 5px 0;
        background: #162032; /* Un peu plus foncé */
        margin: 0;
    }
    .submenu-link {
        padding: 10px 24px 10px 60px; /* Indentation */
        display: block;
        color: #94a3b8;
        font-size: 0.9rem;
        text-decoration: none;
        transition: 0.2s;
    }
    .submenu-link:hover { color: #fff; text-decoration: none; }
    .submenu-link.active { color: #38bdf8; font-weight: 600; }
    .submenu-dot { font-size: 6px; vertical-align: middle; margin-right: 8px; }

    /* Badges */
    .badge-counter {
        background: #ef4444;
        color: white;
        font-size: 0.7rem;
        padding: 2px 8px;
        border-radius: 12px;
        margin-left: auto;
        font-weight: 700;
    }

    /* Footer */
    .sidebar-footer {
        padding: 16px 24px;
        border-top: 1px solid #334155;
        background: #0f172a;
        font-size: 0.8rem;
        color: #64748b;
    }
    .logout-btn {
        display: flex;
        align-items: center;
        color: #ef4444; /* Rouge */
        text-decoration: none;
        font-weight: 600;
        transition: 0.2s;
    }
    .logout-btn:hover { color: #f87171; text-decoration: none; }
</style>

<aside class="admin-sidebar">
    <!-- Header -->
    <div class="sidebar-header">
        <a href="/admin/dashboard" class="sidebar-brand">
            <i class="fas fa-leaf" style="color: #2ecc71;"></i>
            <span>Teferet<span style="font-weight:400; opacity:0.8;">Admin</span></span>
        </a>
    </div>
    
    <!-- Navigation -->
    <nav class="sidebar-nav">
        <ul style="padding:0; margin:0;">
            
            <!-- Dashboard -->
            <li class="menu-item">
                <a href="/admin/dashboard" class="menu-link <?= isActive('/admin/dashboard') ?>">
                    <i class="fas fa-tachometer-alt menu-icon"></i>
                    <span>Tableau de bord</span>
                </a>
            </li>
            
            <li class="menu-section">GESTION COMMERCIALE</li>
            
            <!-- Commandes -->
            <li class="menu-item">
                <a href="/admin/orders" class="menu-link <?= isActive('/admin/orders') ?>">
                    <i class="fas fa-shopping-cart menu-icon"></i>
                    <span>Commandes</span>
                    <?php if ($pendingCount > 0): ?>
                        <span class="badge-counter"><?= $pendingCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
            
            <!-- Produits (Avec sous-menu ouvert si actif) -->
            <?php $isProductSection = strpos($_SERVER['REQUEST_URI'], '/admin/products') !== false; ?>
            <li class="menu-item">
                <a href="/admin/products" class="menu-link <?= $isProductSection ? 'active' : '' ?>" style="<?= $isProductSection ? 'border-left-color: transparent;' : '' ?>">
                    <i class="fas fa-cubes menu-icon"></i>
                    <span>Produits</span>
                    <i class="fas fa-chevron-down ms-auto" style="font-size: 0.7rem; opacity: 0.5;"></i>
                </a>
                
                <!-- Sous-menu (Toujours affiché si on est dans la section produit) -->
                <?php if ($isProductSection || true): // "|| true" pour garder ouvert par défaut si tu préfères ?>
                <ul class="submenu">
                    <li>
                        <a href="/admin/products" class="submenu-link <?= $_SERVER['REQUEST_URI'] === '/admin/products' ? 'active' : '' ?>">
                            <i class="fas fa-circle submenu-dot"></i> Tous les produits
                        </a>
                    </li>
                    <li>
                        <a href="/admin/products/create" class="submenu-link <?= strpos($_SERVER['REQUEST_URI'], 'create') !== false ? 'active' : '' ?>">
                            <i class="fas fa-circle submenu-dot"></i> Nouveau produit
                        </a>
                    </li>
                </ul>
                <?php endif; ?>
            </li>
            
            <li class="menu-item">
                <a href="/admin/categories" class="menu-link <?= isActive('/admin/categories') ?>">
                    <i class="fas fa-tags menu-icon"></i>
                    <span>Catégories</span>
                </a>
            </li>
            
            <li class="menu-section">CLIENTS & ANALYSES</li>
            
            <li class="menu-item">
                <a href="/admin/users" class="menu-link <?= isActive('/admin/users') ?>">
                    <i class="fas fa-users menu-icon"></i>
                    <span>Clients</span>
                </a>
            </li>
            
            <li class="menu-item">
                <a href="/admin/statistics" class="menu-link <?= isActive('/admin/statistics') ?>">
                    <i class="fas fa-chart-pie menu-icon"></i>
                    <span>Statistiques</span>
                </a>
            </li>
            
            <li class="menu-section">PARAMÈTRES</li>
            
            <li class="menu-item">
                <a href="/" target="_blank" class="menu-link">
                    <i class="fas fa-globe menu-icon"></i>
                    <span>Voir le site</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Footer Sidebar -->
    <div class="sidebar-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <div style="font-weight:600; color:#e2e8f0;"><?= htmlspecialchars($_SESSION['user']['first_name'] ?? 'Admin') ?></div>
                <div style="font-size: 0.7rem; opacity: 0.6;">Administrateur</div>
            </div>
            <a href="/auth/logout" class="logout-btn" title="Déconnexion">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</aside>