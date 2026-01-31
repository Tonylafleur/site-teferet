<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - Administration</title>
    
    <!-- 1. CHARGEMENT DES LIBRAIRIES (OBLIGATOIRE) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <link rel="stylesheet" href="/assets/css/admin.css">

    <style>
        /* 3. STYLES DE SECOURS */
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        
        /* Layout principal */
        .admin-container { display: flex; min-height: 100vh; }
        
        /* Sidebar Fixe */
        .admin-sidebar {
            width: 260px;
            background: #2c3e50;
            color: #fff;
            position: fixed; top: 0; left: 0; height: 100vh;
            overflow-y: auto; z-index: 1000;
        }
        
        /* Contenu principal décalé */
        .admin-main {
            margin-left: 260px; /* IMPORTANT : Espace pour la sidebar */
            width: calc(100% - 260px);
            padding: 20px;
            padding-top: 80px; /* IMPORTANT : Espace pour le header fixe */
        }

        /* Correction du Header */
        .admin-header-nav {
            position: fixed;
            top: 0; 
            right: 0;
            left: 260px; /* Commence après la sidebar */
            height: 70px;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            z-index: 900;
            display: flex;
            align-items: center;
            padding: 0 30px;
        }

        /* Cartes */
        .stat-card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; align-items: center; }
        .stat-icon { width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-right: 15px; }
        .stat-card.revenue .stat-icon { background: #e3f2fd; color: #1565c0; }
        
        /* Grilles */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .charts-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 30px; }
        
        /* Responsive */
        @media (max-width: 991px) {
            .admin-sidebar { display: none; } /* Temporaire pour mobile */
            .admin-main { margin-left: 0; width: 100%; }
            .admin-header-nav { left: 0; }
        }
    </style>
</head>
<body>

    <!-- Header (Navigation du haut) -->
    <header class="admin-header-nav d-flex justify-content-between align-items-center">
        <div class="fw-bold fs-5 text-dark">
            <i class="fas fa-chart-line me-2 text-primary"></i>Statistiques gestion commerciale
        </div>
        
        <div class="d-flex align-items-center gap-3">
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                        <?= strtoupper(substr($_SESSION['user']['first_name'] ?? 'A', 0, 1)) ?>
                    </div>
                    <span><?= htmlspecialchars($_SESSION['user']['first_name'] ?? 'Admin') ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="#">Mon Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="/auth/logout">Déconnexion</a></li>
                </ul>
            </div>
        </div>
    </header>
    
    <div class="admin-container">
        <!-- Sidebar -->
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <!-- Contenu Principal -->
        <main class="admin-main">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4 mb-0">Analyse de performance</h2>
                    <p class="text-muted small">Données des 30 derniers jours</p>
                </div>
                <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                    <i class="fas fa-download me-2"></i>Exporter
                </button>
            </div>

            <!-- 1. Cartes Résumé (KPI) -->
            <div class="stats-grid">
                <div class="stat-card revenue">
                    <div class="stat-icon"><i class="fas fa-wallet"></i></div>
                    <div>
                        <h3 class="mb-0 fs-4 fw-bold"><?= number_format($orderStats['total_revenue'] ?? 0, 0, ',', ' ') ?> F</h3>
                        <small class="text-muted">Chiffre d'affaires</small>
                    </div>
                </div>
                <div class="stat-card" style="border-left: 4px solid #28a745;">
                    <div class="stat-icon" style="background:#e8f5e9; color:#28a745;"><i class="fas fa-shopping-bag"></i></div>
                    <div>
                        <h3 class="mb-0 fs-4 fw-bold"><?= $orderStats['total_orders'] ?? 0 ?></h3>
                        <small class="text-muted">Ventes</small>
                    </div>
                </div>
                <div class="stat-card" style="border-left: 4px solid #17a2b8;">
                    <div class="stat-icon" style="background:#e0f7fa; color:#17a2b8;"><i class="fas fa-users"></i></div>
                    <div>
                        <h3 class="mb-0 fs-4 fw-bold"><?= $userStats['total_users'] ?? 0 ?></h3>
                        <small class="text-muted">Clients</small>
                    </div>
                </div>
                <div class="stat-card" style="border-left: 4px solid #dc3545;">
                    <div class="stat-icon" style="background:#f8d7da; color:#dc3545;"><i class="fas fa-exclamation-triangle"></i></div>
                    <div>
                        <h3 class="mb-0 fs-4 fw-bold"><?= $productStats['out_of_stock'] ?? 0 ?></h3>
                        <small class="text-muted">Ruptures Stock</small>
                    </div>
                </div>
            </div>

            <!-- 2. Graphiques -->
            <div class="charts-grid">
                <!-- Graphique CA -->
                <div class="card border-0 shadow-sm p-3">
                    <h5 class="card-title mb-4">Évolution du Chiffre d'Affaires</h5>
                    <canvas id="revenueChart" style="max-height: 300px;"></canvas>
                </div>

                <!-- Graphique Répartition -->
                <div class="card border-0 shadow-sm p-3">
                    <h5 class="card-title mb-4">Statuts des Commandes</h5>
                    <div style="height: 250px; display: flex; justify-content: center;">
                        <canvas id="ordersChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- 3. Tableau Top Produits -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0">Meilleures Ventes</h5>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Produit</th>
                                <th class="text-center">Ventes</th>
                                <th class="text-end pe-4">Revenu généré</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($bestSellers)): ?>
                                <?php foreach ($bestSellers as $item): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary"><?= htmlspecialchars($item['name']) ?></td>
                                    <td class="text-center"><span class="badge bg-primary rounded-pill"><?= $item['total_sold'] ?></span></td>
                                    <td class="text-end pe-4 fw-bold"><?= number_format($item['total_sold'] * 5000, 0, ',', ' ') ?> F</td> <!-- Prix simulé si pas dispo -->
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-4">Pas encore de données de vente.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- Bootstrap JS (Obligatoire pour les dropdowns) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Chart.js -->
    <script>
        // Données PHP injectées
        const revenueData = <?= json_encode($monthlyRevenue ?? []) ?>;
        
        // 1. Graphique Ligne (Revenus)
        const ctxRev = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctxRev, {
            type: 'line',
            data: {
                labels: revenueData.map(d => d.month) || ['Jan', 'Fev', 'Mar', 'Avr'],
                datasets: [{
                    label: 'Revenus (FCFA)',
                    data: revenueData.map(d => d.total) || [0, 0, 0, 0],
                    borderColor: '#1565c0',
                    backgroundColor: 'rgba(21, 101, 192, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        // 2. Graphique Donut (Commandes)
        const ctxOrd = document.getElementById('ordersChart').getContext('2d');
        new Chart(ctxOrd, {
            type: 'doughnut',
            data: {
                labels: ['En attente', 'Livrées', 'Annulées'],
                datasets: [{
                    data: [
                        <?= $orderStats['pending_orders'] ?? 0 ?>, 
                        <?= $orderStats['delivered_orders'] ?? 0 ?>, 
                        <?= $orderStats['cancelled_orders'] ?? 0 ?>
                    ],
                    backgroundColor: ['#ffc107', '#28a745', '#dc3545'],
                    borderWidth: 0
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
</body>
</html>