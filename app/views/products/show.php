<?php
// app/views/products/show.php
?>
<div class="bg-light py-3 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Accueil</a></li>
                <li class="breadcrumb-item"><a href="/produits" class="text-decoration-none text-muted">Boutique</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5">
        <!-- Image Produit -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <img src="/assets/uploads/products/<?= htmlspecialchars($product['image'] ?? 'default.jpg') ?>" 
                     class="card-img-top" 
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     style="max-height: 500px; object-fit: cover;">
            </div>
        </div>

        <!-- Détails Produit -->
        <div class="col-md-6">
            <h1 class="display-5 fw-bold mb-3" style="font-family: 'Playfair Display', serif;">
                <?= htmlspecialchars($product['name']) ?>
            </h1>
            
            <div class="d-flex align-items-center mb-4">
                <h3 class="text-primary fw-bold mb-0 me-3"><?= number_format((float)$product['price'], 2) ?> €</h3>
                <?php if (!empty($product['old_price']) && $product['old_price'] > $product['price']): ?>
                    <span class="text-muted text-decoration-line-through fs-5"><?= number_format((float)$product['old_price'], 2) ?> €</span>
                <?php endif; ?>
            </div>

            <p class="lead text-muted mb-4">
                <?= nl2br(htmlspecialchars($product['description'] ?? '')) ?>
            </p>

            <div class="mb-4">
                <h6 class="text-uppercase fw-bold text-muted small">Ingrédients clés</h6>
                <p><?= htmlspecialchars($product['ingredients'] ?? 'Huile d\'olive, Beurre de karité, Huile de coco') ?></p>
            </div>

            <!-- Formulaire Ajout Panier -->
            <form action="/cart/add" method="POST" class="d-flex align-items-center gap-3 mb-4 p-3 bg-light rounded">
                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                
                <div class="input-group" style="width: 130px;">
                    <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown()">-</button>
                    <input type="number" name="quantity" class="form-control text-center bg-white" value="1" min="1" max="10">
                    <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp()">+</button>
                </div>
                
                <button type="submit" class="btn btn-dark flex-grow-1 py-2">
                    <i class="fas fa-shopping-bag me-2"></i> Ajouter au panier
                </button>
            </form>

            <div class="small text-muted">
                <div class="mb-2"><i class="fas fa-check text-success me-2"></i> En stock - Expédition sous 24h</div>
                <div class="mb-2"><i class="fas fa-shield-alt text-success me-2"></i> Paiement sécurisé</div>
                <div><i class="fas fa-undo text-success me-2"></i> Retour gratuit sous 14 jours</div>
            </div>
        </div>
    </div>

    <!-- Produits Similaires -->
    <?php if (!empty($relatedProducts)): ?>
    <div class="mt-5 pt-5 border-top">
        <h3 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Vous aimerez aussi</h3>
        <div class="row g-4">
            <?php foreach ($relatedProducts as $related): ?>
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <a href="/produit?id=<?= $related['id'] ?>">
                            <img src="/assets/uploads/products/<?= htmlspecialchars($related['image'] ?? 'default.jpg') ?>" 
                                 class="card-img-top" 
                                 style="height: 200px; object-fit: cover;">
                        </a>
                        <div class="card-body text-center p-3">
                            <h6 class="card-title mb-1">
                                <a href="/produit?id=<?= $related['id'] ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($related['name']) ?>
                                </a>
                            </h6>
                            <span class="text-primary fw-bold small"><?= number_format((float)$related['price'], 2) ?> €</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>