<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* --- CORRECTION LAYOUT (CSS) --- */
        :root {
            --sidebar-width: 260px;
            --header-height: 70px; /* Hauteur définie du header */
            --primary-bg: #2c3e50;
            --active-link: #34495e;
            --accent: #3498db;
        }
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; margin: 0; }
        
        /* Conteneur principal */
        .admin-container { display: flex; min-height: 100vh; }

        /* 1. SIDEBAR (Fixe à gauche) */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: var(--primary-bg);
            color: #ecf0f1;
            position: fixed; 
            top: 0; 
            left: 0; 
            height: 100vh;
            overflow-y: auto; 
            z-index: 1000; /* Au-dessus de tout */
        }

        /* 2. HEADER (Fixe en haut, décalé de la sidebar) */
        .admin-header-nav {
            position: fixed;
            top: 0;
            left: var(--sidebar-width); /* Commence après la sidebar */
            right: 0; /* Va jusqu'au bord droit */
            height: var(--header-height);
            background: white;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            z-index: 900; /* En dessous de la sidebar, au-dessus du contenu */
        }

        /* 3. MAIN CONTENT (Le contenu principal) */
        .admin-main {
            margin-left: var(--sidebar-width); /* Espace pour la sidebar */
            width: calc(100% - var(--sidebar-width));
            padding: 30px;
            /* LA CORRECTION EST ICI : On pousse le contenu vers le bas */
            padding-top: calc(var(--header-height) + 30px); 
        }
        
        /* Styles Menu Sidebar */
        .sidebar-header { padding: 20px; background: rgba(0,0,0,0.1); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .menu-section { padding: 15px 25px 5px; font-size: 0.75rem; text-transform: uppercase; color: #95a5a6; font-weight: bold; letter-spacing: 1px; }
        .menu-link {
            display: flex; align-items: center; padding: 12px 25px; color: #bdc3c7; text-decoration: none; transition: 0.3s;
            border-left: 4px solid transparent;
        }
        .menu-link:hover, .menu-link.active { background: var(--active-link); color: white; border-left-color: var(--accent); }
        .menu-link i { width: 25px; margin-right: 10px; text-align: center; }
        .menu-badge { background: #e74c3c; color: white; padding: 2px 6px; border-radius: 10px; font-size: 0.7rem; margin-left: auto; }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card {
            background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex; align-items: center; transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon {
            width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; margin-right: 15px; flex-shrink: 0;
        }
        .stat-info h3 { margin: 0; font-size: 1.5rem; font-weight: 700; color: #2c3e50; }
        .stat-info p { margin: 0; color: #7f8c8d; font-size: 0.9rem; }
        
        /* Couleurs icones */
        .revenue .stat-icon { background: #e3f2fd; color: #1565c0; }
        .orders .stat-icon { background: #e8f5e9; color: #2e7d32; }
        .products .stat-icon { background: #fff3e0; color: #ef6c00; }
        .users .stat-icon { background: #f3e5f5; color: #7b1fa2; }
        .warning .stat-icon { background: #fffde7; color: #fbc02d; }
        .danger .stat-icon { background: #ffebee; color: #c62828; }

        /* Tableaux */
        .data-card { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 30px; }
        .card-header { padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; background: white; }
        .card-header h3 { margin: 0; font-size: 1.1rem; font-weight: 600; color: #444; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { background: #f8f9fa; color: #666; font-size: 0.85rem; text-transform: uppercase; padding: 15px; text-align: left; }
        .data-table td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; color: #444; }
        .data-table tr:hover { background: #fafafa; }

        /* Badges */
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #cce5ff; color: #004085; }
        .status-shipped { background: #d1ecf1; color: #0c5460; }
        .status-delivered { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .stock-badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
        .out-of-stock { background: #f8d7da; color: #721c24; }
        .low-stock { background: #fff3cd; color: #856404; }

        /* Responsive */
        @media (max-width: 991px) {
            .admin-sidebar { transform: translateX(-100%); transition: transform 0.3s; }
            .admin-header-nav { left: 0; }
            .admin-main { margin-left: 0; width: 100%; padding: 1rem; padding-top: 80px; }
            .admin-sidebar.show { transform: translateX(0); }
        }
    </style>
</head>
<body class="admin-dashboard">
    
    <!-- 1. Header (Fixe en haut à droite) -->
    <header class="admin-header-nav">
        <div>
            <h2 class="h4 mb-0 text-dark">Tableau de Bord</h2>
            <span class="text-muted small">Bienvenue, <?= htmlspecialchars($_SESSION['user']['first_name'] ?? 'Admin') ?></span>
        </div>
        <div>
            <span class="badge bg-light text-dark border"><i class="far fa-calendar-alt me-1"></i> <?= date('d/m/Y') ?></span>
        </div>
    </header>
    
    <div class="admin-container">
        <!-- 2. Sidebar (Fixe à gauche) -->
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <!-- 3. Contenu Principal (Décalé) -->
        <main class="admin-main">

            <!-- Messages Flash -->
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert alert-success d-flex align-items-center mb-4">
                    <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['flash_success']; ?>
                    <?php unset($_SESSION['flash_success']); ?>
                </div>
            <?php endif; ?>

            <!-- Grille Statistiques -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon revenue"><i class="fas fa-money-bill-wave"></i></div>
                    <div class="stat-info">
                        <h3><?= number_format($stats['total_revenue'] ?? 0, 0, ',', ' ') ?> F</h3>
                        <p>Chiffre d'affaires</p>
                    </div>
                </div>
                <div class="stat-card orders">
                    <div class="stat-icon orders"><i class="fas fa-shopping-cart"></i></div>
                    <div class="stat-info">
                        <h3><?= $stats['total_orders'] ?? 0 ?></h3>
                        <p>Commandes</p>
                    </div>
                </div>
                <div class="stat-card products">
                    <div class="stat-icon products"><i class="fas fa-cubes"></i></div>
                    <div class="stat-info">
                        <h3><?= $stats['total_products'] ?? 0 ?></h3>
                        <p>Produits</p>
                    </div>
                </div>
                <div class="stat-card users">
                    <div class="stat-icon users"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h3><?= $stats['total_users'] ?? 0 ?></h3>
                        <p>Clients</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning"><i class="fas fa-clock"></i></div>
                    <div class="stat-info">
                        <h3><?= $stats['pending_orders'] ?? 0 ?></h3>
                        <p>En attente</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon danger"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="stat-info">
                        <h3><?= $stats['out_of_stock'] ?? 0 ?></h3>
                        <p>Ruptures</p>
                    </div>
                </div>
            </div>

            <!-- Contenu (Commandes & Stock) -->
            <div class="row g-4">
                <!-- Dernières Commandes -->
                <div class="col-lg-8">
                    <div class="data-card h-100">
                        <div class="card-header">
                            <h3>Dernières Commandes</h3>
                            <a href="/admin/orders" class="btn btn-sm btn-outline-primary">Voir tout</a>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Client</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recentOrders)): ?>
                                        <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td class="fw-bold text-primary">#<?= htmlspecialchars($order['order_number']) ?></td>
                                            <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                                            <td><?= number_format($order['total_amount'], 0, ',', ' ') ?> F</td>
                                            <td>
                                                <span class="status-badge status-<?= $order['status'] ?>">
                                                    <?= $order['status'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="/admin/orders/details/<?= $order['id'] ?>" class="btn btn-sm btn-light border"><i class="fas fa-eye"></i></a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center py-4 text-muted">Aucune commande récente</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Stock Critique -->
                <div class="col-lg-4">
                    <div class="data-card h-100">
                        <div class="card-header border-bottom-0 pb-0">
                            <h3 class="text-danger"><i class="fas fa-exclamation-circle me-2"></i>Stock Faible</h3>
                        </div>
                        <div class="p-0">
                            <?php if (!empty($lowStockProducts)): ?>
                                <table class="data-table">
                                    <tbody>
                                        <?php foreach ($lowStockProducts as $product): ?>
                                        <tr>
                                            <td width="50">
                                                <?php if($product['image']): ?>
                                                    <img src="/assets/uploads/products/<?= $product['image'] ?>" width="40" height="40" class="rounded">
                                                <?php else: ?>
                                                    <div class="bg-light rounded p-2 text-center"><i class="fas fa-image text-muted"></i></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="fw-bold small"><?= htmlspecialchars($product['name']) ?></div>
                                            </td>
                                            <td class="text-end">
                                                <span class="stock-badge <?= $product['stock'] <= 0 ? 'out-of-stock' : 'low-stock' ?>">
                                                    Stock: <?= $product['stock'] ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <div class="text-center py-5 text-muted">
                                    <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                                    <p class="mb-0">Stocks OK</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions Rapides -->
            <div class="form-section mt-4 mb-4">
                <h3 class="h5 mb-3 text-secondary"><i class="fas fa-bolt me-2"></i>Actions Rapides</h3>
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="/admin/products/create" class="btn btn-primary w-100 py-3">
                            <i class="fas fa-plus-circle fa-lg mb-2 d-block"></i> Nouveau Produit
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/admin/orders" class="btn btn-warning w-100 py-3 text-white">
                            <i class="fas fa-clipboard-check fa-lg mb-2 d-block"></i> Gérer Commandes
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/admin/users" class="btn btn-secondary w-100 py-3">
                            <i class="fas fa-users fa-lg mb-2 d-block"></i> Liste Clients
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/" target="_blank" class="btn btn-success w-100 py-3">
                            <i class="fas fa-globe fa-lg mb-2 d-block"></i> Voir le Site
                        </a>
                    </div>
                </div>
            </div>

        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>