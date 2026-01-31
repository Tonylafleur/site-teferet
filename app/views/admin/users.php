<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Clients - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        .admin-container { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 260px; background: #2c3e50; color: #fff; position: fixed; top: 0; left: 0; height: 100vh; z-index: 1000; overflow-y: auto; }
        .admin-main { margin-left: 260px; width: calc(100% - 260px); padding: 30px; padding-top: 100px; }
        .admin-header-nav { position: fixed; top: 0; left: 260px; right: 0; height: 70px; background: white; z-index: 900; box-shadow: 0 1px 4px rgba(0,0,0,0.1); display: flex; align-items: center; padding: 0 30px; }
        @media (max-width: 991px) { .admin-sidebar { display: none; } .admin-main { margin-left: 0; width: 100%; padding-top: 80px; } .admin-header-nav { left: 0; } }
    </style>
</head>
<body class="bg-light">
    
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="h4 fw-bold mb-0">Gestion Clients</h3>
                    <p class="text-muted small">Administrez les comptes utilisateurs</p>
                </div>
                
                <div class="d-flex gap-2">
                    <a href="/admin/users/create" class="btn btn-primary shadow-sm">
                        <i class="fas fa-user-plus me-2"></i>Nouveau Client
                    </a>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Rechercher..." value="<?= htmlspecialchars($search ?? '') ?>">
                        <button class="btn btn-dark"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </div>

            <?php if (file_exists(__DIR__ . '/partials/flash-messages.php')) include __DIR__ . '/partials/flash-messages.php'; ?>

            <div class="card border-0 shadow-sm bg-white rounded-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 text-uppercase text-secondary small fw-bold">Nom</th>
                                <th class="text-uppercase text-secondary small fw-bold">Email</th>
                                <th class="text-uppercase text-secondary small fw-bold">Rôle</th>
                                <th class="text-uppercase text-secondary small fw-bold">Statut</th>
                                <th class="text-uppercase text-secondary small fw-bold">Inscrit le</th>
                                <th class="text-end pe-4 text-uppercase text-secondary small fw-bold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $user): ?>
                                <tr>
                                    <!-- Nom -->
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; color: #2c3e50; font-weight: bold;">
                                                <!-- Extraction des 2 premières lettres du nom -->
                                                <?= strtoupper(substr($user['name'] ?? 'U', 0, 2)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($user['name'] ?? 'Inconnu') ?></div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Email -->
                                    <td>
                                        <a href="mailto:<?= htmlspecialchars($user['email']) ?>" class="text-decoration-none text-muted">
                                            <?= htmlspecialchars($user['email']) ?>
                                        </a>
                                    </td>

                                    <!-- Rôle -->
                                    <td>
                                        <?php if(($user['role'] ?? '') === 'admin'): ?>
                                            <span class="badge bg-danger"><i class="fas fa-user-shield me-1"></i> Admin</span>
                                        <?php else: ?>
                                            <span class="badge bg-info text-dark">Client</span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Statut -->
                                    <td>
                                        <?php if ($user['is_active']): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">Actif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">Bloqué</span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Date -->
                                    <td class="text-muted small">
                                        <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                    </td>

                                    <!-- ACTIONS -->
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <!-- Toggle Status -->
                                            <?php if(($user['role'] ?? '') !== 'admin'): ?>
                                            <form action="/admin/users/toggle" method="POST" class="d-inline">
                                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                                                <button type="submit" class="btn btn-sm btn-light border" 
                                                        title="<?= $user['is_active'] ? 'Bloquer' : 'Activer' ?>">
                                                    <?php if ($user['is_active']): ?>
                                                        <i class="fas fa-lock text-warning"></i>
                                                    <?php else: ?>
                                                        <i class="fas fa-lock-open text-success"></i>
                                                    <?php endif; ?>
                                                </button>
                                            </form>
                                            
                                            <!-- Delete -->
                                            <form action="/admin/users/delete" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce client ?');">
                                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fas fa-users-slash fa-3x mb-3 opacity-25"></i>
                                        <p>Aucun client trouvé.</p>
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