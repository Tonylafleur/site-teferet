<?php
// app/views/shops/index.php
?>

<!-- En-tête Boutique -->
<div class="bg-light py-5 mb-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold" style="font-family: 'Playfair Display', serif;">La Boutique</h1>
        <p class="lead text-muted">Découvrez nos savons artisanaux et soins naturels.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row">
        <!-- Sidebar Filtres -->
        <div class="col-lg-3 mb-5">
            <div class="sticky-top" style="top: 100px;">
                
                <!-- Recherche -->
                <div class="mb-4">
                    <form action="/produits" method="GET">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Rechercher..." value="<?= htmlspecialchars($searchQuery ?? '') ?>">
                            <button class="btn btn-dark" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>

                <!-- Catégories -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-uppercase">Catégories</h6>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="/produits" class="list-group-item list-group-item-action <?= empty($currentCategory) ? 'active bg-dark border-dark' : '' ?>">
                            Tous les produits
                        </a>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <a href="/produits?category=<?= $cat['id'] ?>" 
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= (isset($currentCategory) && $currentCategory == $cat['id']) ? 'active bg-dark border-dark' : '' ?>">
                                    <?= htmlspecialchars($cat['name']) ?>
                                    <span class="badge bg-light text-dark rounded-pill">
                                        <?= isset($cat['count']) ? $cat['count'] : '' ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grille Produits -->
        <div class="col-lg-9">
            <!-- Tri et Résultats -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <span class="text-muted">
                    <strong><?= count($products ?? []) ?></strong> produits trouvés
                </span>
                <select class="form-select form-select-sm w-auto" onchange="location = this.value;">
                    <option value="?sort=created_at&order=desc">Nouveautés</option>
                    <option value="?sort=price&order=asc">Prix croissant</option>
                    <option value="?sort=price&order=desc">Prix décroissant</option>
                    <option value="?sort=name&order=asc">Nom (A-Z)</option>
                </select>
            </div>

            <div class="row g-4">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <div class="position-relative overflow-hidden">
                                    <a href="/produit?id=<?= $product['id'] ?>">
                                        <?php if(!empty($product['image'])): ?>
                                            <img src="/assets/uploads/products/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>" style="height: 250px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                                <i class="fas fa-camera fa-2x text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </a>
                                    <?php if (isset($product['is_featured']) && $product['is_featured']): ?>
                                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3">Top Vente</span>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title h6">
                                        <a href="/produit?id=<?= $product['id'] ?>" class="text-decoration-none text-dark">
                                            <?= htmlspecialchars($product['name']) ?>
                                        </a>
                                    </h5>
                                    <div class="text-primary fw-bold mb-2">
                                        <?= number_format($product['price'], 0, ',', ' ') ?> FCFA
                                    </div>
                                    <form action="/cart/add" method="POST">
                                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                        <button class="btn btn-outline-dark btn-sm w-100">Ajouter au panier</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <h4 class="text-muted">Aucun produit trouvé.</h4>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if (isset($totalPages) && $totalPages > 1): ?>
                <nav class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= ($currentPage == $i) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>