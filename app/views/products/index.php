<?php
// app/views/products/index.php
?>
<div class="bg-light py-3 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Accueil</a></li>
                <li class="breadcrumb-item active">Boutique</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">
    <div class="row">
        <!-- Sidebar Filtres -->
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px; z-index: 1;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Catégories</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="/produits" class="list-group-item list-group-item-action <?= !$currentCategory ? 'active bg-dark border-dark' : '' ?>">
                        Tous les produits
                    </a>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <a href="/produits?category=<?= $cat['id'] ?>" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= $currentCategory == $cat['id'] ? 'active bg-dark border-dark' : '' ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                                <span class="badge bg-light text-dark rounded-pill"><?= $cat['count'] ?? 0 ?></span>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Zone Produits -->
        <div class="col-lg-9">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 p-3 bg-white rounded shadow-sm border">
                <div class="mb-2 mb-md-0">
                    <span class="fw-bold"><?= $totalProducts ?></span> résultat(s)
                    <?php if (!empty($searchQuery)): ?>
                        pour "<em><?= htmlspecialchars($searchQuery) ?></em>"
                    <?php endif; ?>
                </div>
                
                <div class="d-flex align-items-center">
                    <label class="me-2 text-muted small">Trier par:</label>
                    <select class="form-select form-select-sm" style="width: auto;" 
                            onchange="window.location.href='?sort='+this.value.split('|')[0]+'&order='+this.value.split('|')[1]+'&category=<?= $currentCategory ?? '' ?>&q=<?= $searchQuery ?? '' ?>'">
                        <option value="created_at|desc" <?= $currentSort == 'created_at' ? 'selected' : '' ?>>Nouveautés</option>
                        <option value="name|asc" <?= $currentSort == 'name' ? 'selected' : '' ?>>Nom (A-Z)</option>
                        <option value="price|asc" <?= $currentSort == 'price' && $currentOrder == 'asc' ? 'selected' : '' ?>>Prix croissant</option>
                        <option value="price|desc" <?= $currentSort == 'price' && $currentOrder == 'desc' ? 'selected' : '' ?>>Prix décroissant</option>
                    </select>
                </div>
            </div>

            <div class="row g-4">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <div class="position-relative overflow-hidden">
                                    <a href="/produit?id=<?= $product['id'] ?>">
                                        <img src="/assets/uploads/products/<?= htmlspecialchars($product['image'] ?? 'default.jpg') ?>" 
                                             class="card-img-top" 
                                             alt="<?= htmlspecialchars($product['name']) ?>"
                                             style="height: 220px; object-fit: cover;">
                                    </a>
                                    <?php if (isset($product['old_price']) && $product['old_price'] > $product['price']): ?>
                                        <span class="badge bg-danger position-absolute top-0 start-0 m-3">Promo</span>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <small class="text-muted text-uppercase mb-1" style="font-size: 0.75rem;">
                                        <?= htmlspecialchars($product['category_name'] ?? 'Soin') ?>
                                    </small>
                                    <h5 class="card-title h6">
                                        <a href="/produit?id=<?= $product['id'] ?>" class="text-decoration-none text-dark">
                                            <?= htmlspecialchars($product['name']) ?>
                                        </a>
                                    </h5>
                                    <div class="mt-auto d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-primary"><?= number_format((float)$product['price'], 2) ?> €</span>
                                        <a href="/produit?id=<?= $product['id'] ?>" class="btn btn-outline-dark btn-sm rounded-circle">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <h4 class="text-muted">Aucun produit trouvé</h4>
                        <a href="/produits" class="btn btn-primary mt-3">Réinitialiser les filtres</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination Simple -->
            <?php if ($totalPages > 1): ?>
                <nav class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&category=<?= $currentCategory ?>&sort=<?= $currentSort ?>&order=<?= $currentOrder ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>