<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catégories - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .admin-sidebar { width: 260px; background: #2c3e50; color: #fff; position: fixed; top: 0; left: 0; height: 100vh; z-index: 1000; overflow-y: auto; }
        .admin-main { margin-left: 260px; width: calc(100% - 260px); padding: 30px; padding-top: 100px; }
        .admin-header-nav { position: fixed; top: 0; left: 260px; right: 0; height: 70px; background: white; z-index: 900; box-shadow: 0 1px 4px rgba(0,0,0,0.1); display: flex; align-items: center; padding: 0 30px; }
        @media (max-width: 991px) { .admin-sidebar { display: none; } .admin-main { margin-left: 0; width: 100%; } .admin-header-nav { left: 0; } }
    </style>
</head>
<body class="bg-light">
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div class="d-flex">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="h4 fw-bold">Catégories</h3>
                <a href="/admin/categories/create" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Nouvelle Catégorie</a>
            </div>

            <?php if (file_exists(__DIR__ . '/partials/flash-messages.php')) include __DIR__ . '/partials/flash-messages.php'; ?>

            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Image</th>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Statut</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td class="ps-4">
                                        <?php if (!empty($cat['image'])): ?>
                                            <img src="/assets/uploads/<?= htmlspecialchars($cat['image']) ?>" class="rounded border" width="40" height="40">
                                        <?php else: ?>
                                            <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted" style="width:40px;height:40px;"><i class="fas fa-tag"></i></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold"><?= htmlspecialchars($cat['name']) ?></td>
                                    <td class="text-muted small"><?= htmlspecialchars(substr($cat['description'], 0, 50)) ?>...</td>
                                    <td>
                                        <?= $cat['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inac.</span>' ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="/admin/categories/edit?id=<?= $cat['id'] ?>" class="btn btn-sm btn-light border me-1"><i class="fas fa-pen"></i></a>
                                        <form action="/admin/categories/delete" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?');">
                                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                                            <button class="btn btn-sm btn-light border text-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-5">Aucune catégorie.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>