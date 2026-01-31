<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes - Admin</title>
    
    <!-- 1. CHARGEMENT DES LIBRAIRIES -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- 2. STYLE CSS INTÉGRÉ ET CORRIGÉ -->
    <style>
        /* --- RESET ET BASE --- */
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; margin: 0; }
        a { text-decoration: none; }
        
        /* Correction Spécifique pour les listes (Supprime les points) */
        ul, li, .sidebar-menu, .sidebar-menu li { 
            list-style: none !important; 
            margin: 0; 
            padding: 0; 
        }
        
        /* --- LAYOUT PRINCIPAL --- */
        .admin-container { display: flex; min-height: 100vh; }
        
        /* --- SIDEBAR (GAUCHE) --- */
        .admin-sidebar {
            width: 260px;
            background: #2c3e50; /* Bleu nuit */
            color: #fff;
            position: fixed; 
            top: 0; 
            left: 0; 
            height: 100vh;
            overflow-y: auto; 
            z-index: 1000;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        /* Liens du menu */
        .menu-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #b8c7ce;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        .menu-link:hover, .menu-link.active {
            background: #34495e;
            color: #fff;
            border-left-color: #3498db;
            text-decoration: none;
        }
        .menu-link i { width: 25px; margin-right: 10px; text-align: center; }
        
        /* En-tête Sidebar */
        .sidebar-header {
            padding: 20px;
            background: #1a252f;
            text-align: center;
            border-bottom: 1px solid #34495e;
        }
        .sidebar-header h3 { font-size: 1.2rem; margin: 0; color: #fff; }

        /* --- HEADER (HAUT) --- */
        .admin-header-nav {
            position: fixed;
            top: 0;
            left: 260px; /* Décalage */
            right: 0;
            height: 70px;
            background: white;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
            z-index: 900;
            display: flex;
            align-items: center;
            padding: 0 30px;
            justify-content: space-between;
        }

        /* --- CONTENU PRINCIPAL --- */
        .admin-main {
            margin-left: 260px; /* Espace réservé sidebar */
            width: calc(100% - 260px);
            padding: 30px;
            padding-top: 100px; /* Espace réservé header */
        }

        /* --- ELEMENTS UI --- */
        .card { border: none; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); background: white; margin-bottom: 20px; }
        
        /* Tableaux */
        .table th { background-color: #f8f9fa; font-size: 0.85rem; text-transform: uppercase; color: #666; font-weight: 700; padding: 15px; }
        .table td { vertical-align: middle; padding: 15px; color: #444; }
        
        /* Badges */
        .badge-status { padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .bg-pending { background-color: #fff3cd; color: #856404; }
        .bg-confirmed { background-color: #cce5ff; color: #004085; }
        .bg-shipped { background-color: #d1ecf1; color: #0c5460; }
        .bg-delivered { background-color: #d4edda; color: #155724; }
        .bg-cancelled { background-color: #f8d7da; color: #721c24; }

        /* Filtres (Onglets) */
        .nav-pills .nav-link { color: #555; font-weight: 500; margin-right: 5px; border-radius: 5px; padding: 10px 20px; }
        .nav-pills .nav-link.active { background-color: #2c3e50; color: white; }
        
        /* Responsive Mobile */
        @media (max-width: 991px) {
            .admin-sidebar { display: none; } 
            .admin-main { margin-left: 0; width: 100%; padding-top: 80px; }
            .admin-header-nav { left: 0; }
        }
    </style>
</head>
<body class="bg-light">
    
    <!-- 3. INCLUSION DU HEADER -->
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <!-- 4. INCLUSION DE LA SIDEBAR -->
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-main">
            
            <!-- Titre de la page -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4 mb-1 text-dark fw-bold">Gestion des Commandes</h2>
                    <p class="text-muted small mb-0">Suivez et traitez les commandes clients</p>
                </div>
                <div>
                    <button class="btn btn-outline-primary btn-sm"><i class="fas fa-download me-2"></i>Exporter CSV</button>
                </div>
            </div>

            <!-- Messages Flash -->
            <?php if (file_exists(__DIR__ . '/partials/flash-messages.php')) include __DIR__ . '/partials/flash-messages.php'; ?>

            <!-- Filtres par Statut -->
            <div class="card mb-4">
                <div class="card-body py-3">
                    <ul class="nav nav-pills">
                        <?php 
                        $currentStatus = $_GET['status'] ?? ''; 
                        $statuses = [
                            '' => 'Toutes', 
                            'pending' => 'En attente', 
                            'confirmed' => 'Confirmées', 
                            'shipped' => 'Expédiées', 
                            'delivered' => 'Livrées', 
                            'cancelled' => 'Annulées'
                        ];
                        ?>
                        <?php foreach ($statuses as $key => $label): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= (string)$currentStatus === (string)$key ? 'active' : '' ?>" 
                                   href="/admin/orders<?= $key ? '?status='.$key : '' ?>">
                                    <?= $label ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Tableau des Commandes -->
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Référence</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($orders)): ?>
                                <?php foreach ($orders as $order): ?>
                                    <?php 
                                        $statusClass = match($order['status']) {
                                            'pending' => 'bg-pending',
                                            'confirmed' => 'bg-confirmed',
                                            'shipped' => 'bg-shipped',
                                            'delivered' => 'bg-delivered',
                                            'cancelled' => 'bg-cancelled',
                                            default => 'bg-light text-dark border'
                                        };
                                        $statusLabel = ucfirst($order['status']);
                                    ?>
                                    <tr>
                                        <td class="ps-4">
                                            <a href="/admin/orders/details/<?= $order['id'] ?>" class="fw-bold text-primary text-decoration-none">
                                                #<?= htmlspecialchars($order['order_number']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></div>
                                            <div class="small text-muted"><?= htmlspecialchars($order['email']) ?></div>
                                        </td>
                                        <td>
                                            <?= date('d/m/Y', strtotime($order['created_at'])) ?><br>
                                            <small class="text-muted"><?= date('H:i', strtotime($order['created_at'])) ?></small>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-dark"><?= number_format($order['total_amount'], 0, ',', ' ') ?> F</span>
                                        </td>
                                        <td>
                                            <span class="badge-status <?= $statusClass ?>">
                                                <?= $statusLabel ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="/admin/orders/details/<?= $order['id'] ?>" class="btn btn-sm btn-light border shadow-sm" title="Voir les détails">
                                                <i class="fas fa-eye text-secondary"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted mb-3"><i class="fas fa-box-open fa-3x opacity-25"></i></div>
                                        <h5 class="fw-normal text-muted">Aucune commande trouvée</h5>
                                        <?php if(!empty($currentStatus)): ?>
                                            <a href="/admin/orders" class="btn btn-sm btn-outline-primary mt-2">Voir toutes</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>