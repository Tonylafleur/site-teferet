<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Produit - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .admin-sidebar { width: 260px; background: #2c3e50; color: #fff; position: fixed; top: 0; left: 0; height: 100vh; z-index: 1000; overflow-y: auto; }
        .admin-main { margin-left: 260px; width: calc(100% - 260px); padding: 30px; padding-top: 100px; }
        .admin-header-nav { position: fixed; top: 0; left: 260px; right: 0; height: 70px; background: white; z-index: 900; box-shadow: 0 1px 4px rgba(0,0,0,0.1); display: flex; align-items: center; padding: 0 30px; }
        @media (max-width: 991px) { .admin-sidebar { display: none; } .admin-main { margin-left: 0; width: 100%; } .admin-header-nav { left: 0; } }
    </style>
</head>
<body class="bg-light">
    <?php include __DIR__ . '/../admin/partials/header.php'; ?>
    <div class="d-flex">
        <?php include __DIR__ . '/../admin/partials/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="d-flex justify-content-between mb-4">
                <h3 class="h4 mb-0 fw-bold">Nouveau Produit</h3>
                <a href="/admin/products" class="btn btn-outline-secondary">Retour</a>
            </div>

            <?php if (file_exists(__DIR__ . '/../admin/partials/flash-messages.php')) include __DIR__ . '/../admin/partials/flash-messages.php'; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="/admin/products/store" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?? '' ?>">
                        
                        <div class="row g-4">
                            <!-- Colonne Gauche -->
                            <div class="col-lg-8">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-uppercase">Nom du produit *</label>
                                    <input type="text" name="name" class="form-control" required placeholder="Ex: Savon Karité">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-uppercase">Description</label>
                                    <textarea name="description" class="form-control" rows="6"></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small text-uppercase">Ingrédients</label>
                                        <textarea name="ingredients" class="form-control" rows="3"></textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold small text-uppercase">Bénéfices</label>
                                        <textarea name="benefits" class="form-control" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Colonne Droite -->
                            <div class="col-lg-4">
                                <div class="card bg-light border-0 p-3 mb-3">
                                    <label class="form-label fw-bold small text-uppercase">Prix & Stock</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">FCFA</span>
                                        <input type="number" name="price" class="form-control" required placeholder="Prix">
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">Stock</span>
                                        <input type="number" name="stock" class="form-control" value="0">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-uppercase">Catégorie *</label>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">Choisir...</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-uppercase">Image principale</label>
                                    <input type="file" name="image" class="form-control">
                                </div>
                                
                                <hr>
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                    <label class="form-check-label">Produit Actif</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_featured" value="1">
                                    <label class="form-check-label">Mettre en avant</label>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        <button type="submit" class="btn btn-success px-5 fw-bold">ENREGISTRER</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>