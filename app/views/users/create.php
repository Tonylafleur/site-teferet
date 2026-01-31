<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Client - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/admin.css">
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .admin-sidebar { width: 260px; background: #2c3e50; color: #fff; position: fixed; top: 0; left: 0; height: 100vh; z-index: 1000; overflow-y: auto; }
        .admin-main { margin-left: 260px; width: calc(100% - 260px); padding: 30px; padding-top: 100px; }
        .admin-header-nav { position: fixed; top: 0; left: 260px; right: 0; height: 70px; background: white; z-index: 900; box-shadow: 0 1px 4px rgba(0,0,0,0.1); display: flex; align-items: center; padding: 0 30px; }
        @media (max-width: 991px) { .admin-sidebar { display: none; } .admin-main { margin-left: 0; width: 100%; padding-top: 80px; } .admin-header-nav { left: 0; } }
    </style>
</head>
<body class="bg-light">
    
    <?php include __DIR__ . '/../admin/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/../admin/partials/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="d-flex justify-content-between mb-4">
                <h3 class="h4 mb-0 fw-bold">Ajouter un Utilisateur</h3>
                <a href="/admin/users" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
            </div>

            <?php if (file_exists(__DIR__ . '/../admin/partials/flash-messages.php')) include __DIR__ . '/../admin/partials/flash-messages.php'; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="/admin/users/store" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?? '' ?>">
                        
                        <div class="row g-4">
                            <!-- Identité -->
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3"><i class="fas fa-user me-2"></i>Identité</h5>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Prénom *</label>
                                    <input type="text" name="first_name" class="form-control" required placeholder="Ex: Jean">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nom *</label>
                                    <input type="text" name="last_name" class="form-control" required placeholder="Ex: Dupont">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Téléphone</label>
                                    <input type="text" name="phone" class="form-control" placeholder="+237...">
                                </div>
                            </div>

                            <!-- Connexion & Rôle -->
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3"><i class="fas fa-lock me-2"></i>Accès</h5>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Email *</label>
                                    <input type="email" name="email" class="form-control" required placeholder="email@exemple.com">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Mot de passe provisoire *</label>
                                    <input type="password" name="password" class="form-control" required placeholder="Minimum 6 caractères">
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Rôle</label>
                                        <select name="role" class="form-select">
                                            <option value="user">Client</option>
                                            <option value="admin">Administrateur</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-center pt-4">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked id="activeSwitch">
                                            <label class="form-check-label" for="activeSwitch">Compte Actif</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        <div class="text-end">
                            <button type="submit" class="btn btn-success px-5 fw-bold">
                                <i class="fas fa-save me-2"></i> CRÉER LE COMPTE
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>