<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang'] ?? 'fr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teferet Cosmétiques - Savons Naturels Africains</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-top">
                <div class="logo">
                    <img src="/assets/images/teferetLogo.jpeg" alt="Teferet Cosmétiques">
                    <span>Teferet Cosmétiques</span>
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
                            <span class="cart-count"><?php echo $_SESSION['cart_count'] ?? 0; ?></span>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Savons Naturels aux Essences Africaines</h1>
                <p>Découvrez notre collection unique de savons artisanaux fabriqués avec des essences naturelles d'Afrique</p>
                <a href="/products" class="btn btn-primary">Découvrir nos produits</a>
            </div>
        </div>
    </section>

    <!-- Catégories -->
    <section class="categories">
        <div class="container">
            <h2>Nos Catégories d'Essences</h2>
            <div class="categories-grid">
                <?php foreach ($categories as $category): ?>
                <div class="category-card">
                    <img src="/assets/images/categories/<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>">
                    <h3><?php echo $category['name']; ?></h3>
                    <a href="/products?category=<?php echo $category['id']; ?>" class="btn btn-outline">Voir les produits</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Produits en vedette -->
    <section class="featured-products">
        <div class="container">
            <h2>Produits Populaires</h2>
            <div class="products-grid">
                <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card">
                    <img src="/uploads/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    <div class="product-info">
                        <h3><?php echo $product['name']; ?></h3>
                        <p class="essence">Essence: <?php echo $product['essence']; ?></p>
                        <p class="weight">Poids: <?php echo $product['weight']; ?>g</p>
                        <div class="price"><?php echo formatPrice($product['price']); ?></div>
                        <div class="product-actions">
                            <a href="/products/<?php echo $product['id']; ?>" class="btn btn-outline">Voir détails</a>
                            <button class="btn btn-primary add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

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
</body>
</html>