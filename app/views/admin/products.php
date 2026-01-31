<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - Admin</title>
    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        .admin-container { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 260px; background: #2c3e50; color: #fff; position: fixed; top: 0; left: 0; height: 100vh; z-index: 1000; overflow-y: auto; }
        .admin-main { margin-left: 260px; width: calc(100% - 260px); padding: 30px; padding-top: 100px; }
        .admin-header-nav { position: fixed; top: 0; left: 260px; right: 0; height: 70px; background: white; z-index: 900; box-shadow: 0 1px 4px rgba(0,0,0,0.1); display: flex; align-items: center; padding: 0 30px; }
        
        .card { border: none; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); background: white; }
        .table th { background: #f8f9fa; font-size: 0.85rem; text-transform: uppercase; color: #666; font-weight: 700; padding: 15px; }
        .table td { vertical-align: middle; padding: 15px; }
        
        @media (max-width: 991px) {
            .admin-sidebar { display: none; }
            .admin-main { margin-left: 0; width: 100%; padding-top: 80px; }
            .admin-header-nav { left: 0; }
        }
    </style>
</head>
<body class="bg-light">
    
    <!-- HEADER -->
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <!-- SIDEBAR -->
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-main">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4 mb-1 text-dark fw-bold">Gestion des Produits</h2>
                    <p class="text-muted small mb-0">Catalogue des savons</p>
                </div>
                <a href="/admin/products/create" class="btn btn-primary shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i>Nouveau Produit
                </a>
            </div>

            <?php if (file_exists(__DIR__ . '/partials/flash-messages.php')) include __DIR__ . '/partials/flash-messages.php'; ?>

            <!-- Filtres -->
            <div class="card mb-4">
                <div class="card-body">
                    <form action="/admin/products" method="GET" class="row g-2">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control border-start-0" placeholder="Rechercher..." value="<?= htmlspecialchars($search ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-select">
                                <option value="">Toutes les catégories</option>
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-dark w-100">Filtrer</button>
                        </div>
                        <div class="col-md-2">
                            <a href="/admin/products" class="btn btn-outline-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tableau -->
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Image</th>
                                <th>Produit</th>
                                <th>Prix</th>
                                <th>Stock</th>
                                <th>Catégorie</th>
                                <th>Statut</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <?php if (!empty($product['image'])): ?>
                                                <img src="/assets/uploads/products/<?= htmlspecialchars($product['image']) ?>" class="rounded border" style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted" style="width: 40px; height: 40px;"><i class="fas fa-soap"></i></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold"><?= htmlspecialchars($product['name']) ?></div>
                                            <?php if ($product['is_featured']): ?>
                                                <span class="badge bg-warning text-dark" style="font-size: 0.6em;">TOP</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold text-primary"><?= number_format($product['price'], 0, ',', ' ') ?> F</td>
                                        <td>
                                            <?php if ($product['stock'] <= 0): ?>
                                                <span class="badge bg-danger">Rupture</span>
                                            <?php elseif ($product['stock'] < 5): ?>
                                                <span class="text-danger fw-bold"><?= $product['stock'] ?></span>
                                            <?php else: ?>
                                                <span class="text-success"><?= $product['stock'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($product['category_name'] ?? 'Aucune') ?></td>
                                        <td>
                                            <?php if ($product['is_active']): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Actif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">Inactif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="/admin/products/edit?id=<?= $product['id'] ?>" class="btn btn-sm btn-light border me-1"><i class="fas fa-pen text-secondary"></i></a>
                                            <form action="/admin/products/delete" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce produit ?');">
                                                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                                                <button class="btn btn-sm btn-light border text-danger"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i>
                                        <p>Aucun produit trouvé.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>