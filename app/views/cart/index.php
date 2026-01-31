<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Return a CSRF token stored in session, generating one when missing.
 *
 * Note: defining this helper directly in the view avoids "undefined function"
 * errors when the template calls <?= generateCsrfToken() ?>.
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang'] ?? 'fr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier - Teferet Cosmétiques</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="cart-page">
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-top">
                <div class="logo">
                    <a href="/">
                        <img src="/assets/images/logo.png" alt="Teferet Cosmétiques">
                        <span>Teferet Cosmétiques</span>
                    </a>
                </div>
                
                <div class="header-actions">
                    <!-- Sélecteur de langue -->
                    <div class="language-selector">
                        <select id="language-switcher">
                            <option value="fr" <?php echo ($_SESSION['lang'] ?? 'fr') === 'fr' ? 'selected' : ''; ?>>Français</option>
                            <option value="en" <?php echo ($_SESSION['lang'] ?? 'fr') === 'en' ? 'selected' : ''; ?>>English</option>
                            <option value="ru" <?php echo ($_SESSION['lang'] ?? 'fr') === 'ru' ? 'selected' : ''; ?>>Русский</option>
                        </select>
                    </div>
                    
                    <!-- Panier -->
                    <div class="cart-icon">
                        <a href="/cart">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count"><?php echo $cartData['items_count'] ?? 0; ?></span>
                        </a>
                    </div>
                    
                    <!-- Compte utilisateur -->
                    <div class="user-account">
                        <?php if (isset($_SESSION['user'])): ?>
                            <a href="/user/profile"><i class="fas fa-user"></i></a>
                        <?php else: ?>
                            <a href="/user/login"><i class="fas fa-sign-in-alt"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="main-nav">
                <ul>
                    <li><a href="/">Accueil</a></li>
                    <li class="dropdown">
                        <a href="#">Actualité <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="/about">Présentation</a></li>
                            <li><a href="/team">Équipe</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#">Services <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="/services/production">Production</a></li>
                            <li><a href="/services/formation">Formation</a></li>
                        </ul>
                    </li>
                    <li><a href="/products">Produits</a></li>
                    <li><a href="/boutiques">Boutiques</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Fil d'Ariane -->
    <nav class="breadcrumb">
        <div class="container">
            <ul>
                <li><a href="/">Accueil</a></li>
                <li class="current">Panier</li>
            </ul>
        </div>
    </nav>

    <!-- Contenu Principal -->
    <main class="main-content">
        <div class="container">
            <!-- Messages Flash -->
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="flash-message flash-success">
                    <div class="flash-content">
                        <i class="fas fa-check-circle"></i>
                        <span><?= $_SESSION['flash_success']; ?></span>
                    </div>
                    <button class="flash-close" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                    <?php unset($_SESSION['flash_success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="flash-message flash-error">
                    <div class="flash-content">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?= $_SESSION['flash_error']; ?></span>
                    </div>
                    <button class="flash-close" onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                    <?php unset($_SESSION['flash_error']); ?>
                </div>
            <?php endif; ?>

            <div class="cart-container">
                <div class="cart-header">
                    <h1><i class="fas fa-shopping-cart"></i> Votre Panier</h1>
                    <p><?= $cartData['items_count'] ?? 0 ?> article(s) dans votre panier</p>
                </div>

                <?php if (empty($cartData['items'])): ?>
                    <!-- Panier vide -->
                    <div class="empty-cart">
                        <div class="empty-cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h2>Votre panier est vide</h2>
                        <p>Découvrez nos savons naturels aux essences africaines et remplissez votre panier !</p>
                        <div class="empty-cart-actions">
                            <a href="/products" class="btn btn-primary btn-large">
                                <i class="fas fa-shopping-bag"></i> Découvrir nos produits
                            </a>
                            <a href="/" class="btn btn-outline">
                                <i class="fas fa-home"></i> Retour à l'accueil
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Panier avec articles -->
                    <div class="cart-content">
                        <div class="cart-items">
                            <?php foreach ($cartData['items'] as $item): ?>
                            <div class="cart-item" data-product-id="<?= $item['product_id'] ?>">
                                <div class="item-image">
                                    <?php if ($item['product_image']): ?>
                                        <img src="/uploads/products/<?= $item['product_image'] ?>" 
                                             alt="<?= $item['product_name'] ?>">
                                    <?php else: ?>
                                        <div class="no-image">
                                            <i class="fas fa-cube"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="item-details">
                                    <h3 class="item-name">
                                        <a href="/products/<?= $item['product']['id'] ?? $item['product_id'] ?>">
                                            <?= $item['product_name'] ?>
                                        </a>
                                    </h3>
                                    <p class="item-essence">Essence: <?= $item['essence'] ?></p>
                                    <p class="item-weight">Poids: <?= $item['weight'] ?>g</p>
                                    
                                    <?php if (isset($item['product']) && $item['product']['quantity'] < $item['quantity']): ?>
                                        <div class="stock-warning">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            Stock insuffisant. Quantité disponible: <?= $item['product']['quantity'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="item-quantity">
                                    <label>Quantité:</label>
                                    <div class="quantity-controls">
                                        <button type="button" class="quantity-btn" 
                                                onclick="updateQuantity(<?= $item['product_id'] ?>, <?= $item['quantity'] - 1 ?>)">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" class="quantity-input" 
                                               value="<?= $item['quantity'] ?>" 
                                               min="1" 
                                               max="<?= $item['product']['quantity'] ?? 99 ?>"
                                               onchange="updateQuantity(<?= $item['product_id'] ?>, this.value)">
                                        <button type="button" class="quantity-btn" 
                                                onclick="updateQuantity(<?= $item['product_id'] ?>, <?= $item['quantity'] + 1 ?>)">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="item-price">
                                    <div class="price-amount">
                                        <?= number_format($item['total_price'], 0, ',', ' ') ?> FCFA
                                    </div>
                                    <div class="price-unit">
                                        <?= number_format($item['price'], 0, ',', ' ') ?> FCFA l'unité
                                    </div>
                                </div>
                                
                                <div class="item-actions">
                                    <button type="button" class="btn-remove" 
                                            onclick="removeFromCart(<?= $item['product_id'] ?>)"
                                            title="Supprimer du panier">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="cart-sidebar">
                            <div class="cart-summary">
                                <h3>Récapitulatif</h3>
                                
                                <div class="summary-row">
                                    <span>Sous-total (<?= $cartData['items_count'] ?> articles)</span>
                                    <span><?= number_format($cartData['total'], 0, ',', ' ') ?> FCFA</span>
                                </div>
                                
                                <div class="summary-row">
                                    <span>Frais de livraison</span>
                                    <span class="shipping-cost">
                                        <?php
                                        $shippingCost = $this->calculateShipping($cartData['total_weight'] ?? 0);
                                        echo $shippingCost > 0 ? number_format($shippingCost, 0, ',', ' ') . ' FCFA' : 'Gratuit';
                                        ?>
                                    </span>
                                </div>
                                
                                <?php if ($shippingCost === 0): ?>
                                    <div class="shipping-info">
                                        <i class="fas fa-truck"></i>
                                        Livraison gratuite à partir de 20 000 FCFA
                                    </div>
                                <?php endif; ?>
                                
                                <div class="summary-row total">
                                    <strong>Total</strong>
                                    <strong class="total-amount">
                                        <?= number_format($cartData['total'] + $shippingCost, 0, ',', ' ') ?> FCFA
                                    </strong>
                                </div>
                                
                                <div class="cart-actions">
                                    <a href="/checkout" class="btn btn-primary btn-large btn-block">
                                        <i class="fas fa-credit-card"></i> Procéder au paiement
                                    </a>
                                    
                                    <button type="button" class="btn btn-outline btn-block" onclick="clearCart()">
                                        <i class="fas fa-trash"></i> Vider le panier
                                    </button>
                                    
                                    <a href="/products" class="btn btn-secondary btn-block">
                                        <i class="fas fa-arrow-left"></i> Continuer mes achats
                                    </a>
                                </div>
                            </div>
                            
                            <div class="cart-features">
                                <div class="feature-item">
                                    <i class="fas fa-shield-alt"></i>
                                    <div>
                                        <strong>Paiement sécurisé</strong>
                                        <small>Vos données sont protégées</small>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-truck"></i>
                                    <div>
                                        <strong>Livraison rapide</strong>
                                        <small>2-5 jours ouvrés</small>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-undo"></i>
                                    <div>
                                        <strong>Retour facile</strong>
                                        <small>14 jours pour changer d'avis</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Produits recommandés -->
                    <section class="recommended-products">
                        <h2>Vous aimerez aussi</h2>
                        <div class="products-grid">
                            <!-- Les produits recommandés seraient chargés dynamiquement -->
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="/assets/images/products/savon-moringa.jpg" alt="Savon Moringa">
                                </div>
                                <div class="product-info">
                                    <h3>Savon Moringa</h3>
                                    <p class="essence">Essence: Moringa</p>
                                    <p class="weight">Poids: 100g</p>
                                    <div class="price">5 000 FCFA</div>
                                    <div class="product-actions">
                                        <button class="btn btn-primary add-to-cart" data-product-id="3">
                                            Ajouter au panier
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="/assets/images/products/savon-baobab.jpg" alt="Savon Baobab">
                                </div>
                                <div class="product-info">
                                    <h3>Savon Baobab</h3>
                                    <p class="essence">Essence: Baobab</p>
                                    <p class="weight">Poids: 100g</p>
                                    <div class="price">6 000 FCFA</div>
                                    <div class="product-actions">
                                        <button class="btn btn-primary add-to-cart" data-product-id="4">
                                            Ajouter au panier
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Teferet Cosmétiques</h3>
                    <p>Fabrication et vente de savons naturels aux essences africaines</p>
                </div>
                <div class="footer-section">
                    <h4>Liens rapides</h4>
                    <ul>
                        <li><a href="/about">À propos</a></li>
                        <li><a href="/products">Produits</a></li>
                        <li><a href="/contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: contact@teferet-cosmetiques.com</p>
                    <p>Tél: +237 699 156 460</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="/assets/js/main.js"></script>
    <script>
        // Mise à jour de la quantité
        function updateQuantity(productId, quantity) {
            if (quantity < 1) {
                removeFromCart(productId);
                return;
            }
            
            fetch('/cart/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity,
                    csrf_token: '<?= generateCsrfToken() ?>'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Erreur lors de la mise à jour', 'error');
            });
        }
        
        // Suppression d'un article
        function removeFromCart(productId) {
            if (confirm('Supprimer cet article du panier ?')) {
                fetch('/cart/remove', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        csrf_token: '<?= generateCsrfToken() ?>'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Erreur lors de la suppression', 'error');
                });
            }
        }
        
        // Vider le panier
        function clearCart() {
            if (confirm('Vider complètement votre panier ?')) {
                fetch('/cart/clear', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        csrf_token: '<?= generateCsrfToken() ?>'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Erreur lors du vidage du panier', 'error');
                });
            }
        }
        
        // Fonction de notification
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `flash-message flash-${type}`;
            notification.innerHTML = `
                <div class="flash-content">
                    <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
                    <span>${message}</span>
                </div>
                <button class="flash-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }
        
        // Gestion du changement de langue
        document.getElementById('language-switcher')?.addEventListener('change', function(e) {
            const lang = e.target.value;
            fetch('/change-language', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ lang: lang })
            }).then(() => {
                window.location.reload();
            });
        });
    </script>
</body>
</html>