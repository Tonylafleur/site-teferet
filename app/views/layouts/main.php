<?php
// Layout principal - app/views/layouts/main.php - Teferet Cosmétiques
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Teferet Cosmétiques - Savons Naturels') ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <!-- Styles personnalisés -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
    
    <!-- Meta tags -->
    <meta name="description" content="<?= htmlspecialchars($pageDescription ?? 'Teferet Cosmétiques - Savons naturels artisanaux fabriqués au Cameroun avec des ingrédients 100% bio. Découvrez notre collection de soins naturels pour le corps et le visage.') ?>">
    <meta name="keywords" content="<?= htmlspecialchars($pageKeywords ?? 'savons naturels, cosmétiques bio, fait main, artisanat, produits naturels, soins peau') ?>">
    <meta name="author" content="Teferet Cosmétiques">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle ?? 'Teferet Cosmétiques - Savons Naturels') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription ?? 'Savons naturels artisanaux fabriqués au Cameroun avec des ingrédients 100% bio.') ?>">
    <meta property="og:image" content="/assets/images/og-image.jpg">
    <meta property="og:url" content="<?= isset($_SERVER['HTTPS']) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ?>">
    <meta property="og:type" content="website">
    
    <!-- CSS additionnel spécifique à la page -->
    <?php if (isset($css_files)): ?>
        <?php foreach ($css_files as $css_file): ?>
            <link rel="stylesheet" href="<?= $css_file ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <style>
        :root {
            --primary-brown: #8b4513;
            --secondary-brown: #654321;
            --accent-gold: #d4af37;
            --cream: #f5f5dc;
            --light-beige: #f8f5f0;
            --dark-text: #333333;
            --light-text: #666666;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            color: var(--dark-text);
            background-color: var(--light-beige);
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-brown);
        }
        
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <!-- Top Bar -->
        <div class="top-bar bg-dark text-light py-2">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <small>
                            <i class="fas fa-truck me-1"></i>
                            Livraison offerte dès 30 000FCFA d'achat
                        </small>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <small>
                            <i class="fas fa-phone me-1"></i>
                            +237 672 65 19 59
                            <span class="mx-2">|</span>
                            <i class="fas fa-envelope me-1"></i>
                            contact@teferet-cosmetiques.com
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <!-- Logo -->
                <a class="navbar-brand" href="/">
                    <i class="fas fa-leaf text-success me-2"></i>
                    Teferet Cosmétiques
                </a>

                <!-- Mobile Toggle -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navigation Links -->
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/">Accueil</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                Nos Savons
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/products">Tous les produits</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/products/category/visage">Soin du Visage</a></li>
                                <li><a class="dropdown-item" href="/products/category/corps">Soin du Corps</a></li>
                                <li><a class="dropdown-item" href="/products/category/homme">Univers Homme</a></li>
                                <li><a class="dropdown-item" href="/products/category/sensibles">Peaux Sensibles</a></li>
                                <li><a class="dropdown-item" href="/products/category/promotions">Promotions</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/about">Notre Histoire</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/blog">Blog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/contact">Contact</a>
                        </li>
                    </ul>

                    <!-- Search Bar -->
                    <form class="d-flex me-3" action="/products/search" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" name="q" placeholder="Rechercher un produit..." aria-label="Rechercher">
                            <button class="btn btn-outline-success" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>

                    <!-- User Actions -->
                    <ul class="navbar-nav">
                        <?php if (isset($_SESSION['user'])): ?>
                            <!-- Utilisateur connecté -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user me-1"></i>
                                    <?= htmlspecialchars($_SESSION['user']['first_name'] ?? 'Mon compte') ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/account"><i class="fas fa-user-circle me-2"></i>Mon compte</a></li>
                                    <li><a class="dropdown-item" href="/orders"><i class="fas fa-shopping-bag me-2"></i>Mes commandes</a></li>
                                    <li><a class="dropdown-item" href="/wishlist"><i class="fas fa-heart me-2"></i>Ma liste de souhaits</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                        <li><a class="dropdown-item" href="/admin/dashboard"><i class="fas fa-cog me-2"></i>Administration</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                    <?php endif; ?>
                                    <li><a class="dropdown-item" href="/auth/logout"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link position-relative" href="/wishlist">
                                    <i class="fas fa-heart"></i>
                                    <?php if (isset($_SESSION['wishlist_count']) && $_SESSION['wishlist_count'] > 0): ?>
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            <?= $_SESSION['wishlist_count'] ?>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link position-relative" href="/cart">
                                    <i class="fas fa-shopping-cart"></i>
                                    Panier
                                    <?php if (isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                                            <?= $_SESSION['cart_count'] ?>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php else: ?>
                            <!-- Utilisateur non connecté -->
                            <li class="nav-item">
                                <a class="nav-link" href="/auth/login">
                                    <i class="fas fa-sign-in-alt me-1"></i>
                                    Connexion
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/auth/register">
                                    <i class="fas fa-user-plus me-1"></i>
                                    Inscription
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/cart">
                                    <i class="fas fa-shopping-cart"></i>
                                    Panier
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Messages Flash -->
    <?php if (isset($_SESSION['flash_messages'])): ?>
        <div class="container mt-3">
            <?php foreach ($_SESSION['flash_messages'] as $message): ?>
                <div class="alert alert-<?= $message['type'] ?> alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($message['text']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endforeach; ?>
            <?php unset($_SESSION['flash_messages']); ?>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="min-vh-100">
        <?php if (isset($content)): ?>
            <?= $content ?>
        <?php else: ?>
            <div class="container mt-5">
                <div class="alert alert-warning text-center">
                    <h4>Contenu non disponible</h4>
                    <p>La page que vous recherchez est temporairement indisponible.</p>
                    <a href="/" class="btn btn-primary mt-2">Retour à l'accueil</a>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light pt-5">
        <div class="container">
            <div class="row">
                <!-- Informations -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-leaf me-2 text-success"></i>
                        Teferet Cosmétiques
                    </h5>
                    <p class="text-muted">Fabricant de savons naturels artisanaux depuis 2022. Des produits 100% naturels, fabriqués au Cameroun avec amour et respect de l'environnement.</p>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>

                <!-- Liens rapides -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="mb-3">Navigation</h6>
                    <ul class="list-unstyled">
                        <li><a href="/" class="text-muted text-decoration-none">Accueil</a></li>
                        <li><a href="/products" class="text-muted text-decoration-none">Nos produits</a></li>
                        <li><a href="/about" class="text-muted text-decoration-none">Notre histoire</a></li>
                        <li><a href="/blog" class="text-muted text-decoration-none">Blog</a></li>
                        <li><a href="/contact" class="text-muted text-decoration-none">Contact</a></li>
                    </ul>
                </div>

                <!-- Catégories -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="mb-3">Catégories</h6>
                    <ul class="list-unstyled">
                        <li><a href="/products/category/visage" class="text-muted text-decoration-none">Soin du visage</a></li>
                        <li><a href="/products/category/corps" class="text-muted text-decoration-none">Soin du corps</a></li>
                        <li><a href="/products/category/homme" class="text-muted text-decoration-none">Univers homme</a></li>
                        <li><a href="/products/category/sensibles" class="text-muted text-decoration-none">Peaux sensibles</a></li>
                    </ul>
                </div>

                <!-- Contact & Informations -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h6 class="mb-3">Contact & Informations</h6>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Rue en pavée face Mairie, Douala-Bonassama
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            +237 672 65 19 59
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            contact@teferet-cosmetiques.com
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-clock me-2"></i>
                            Lun-Ven: 9h-18h
                        </li>
                    </ul>
                    <div class="payment-methods mt-3">
                        <small class="text-muted d-block mb-2">Paiements sécurisés acceptés :</small>
                        <div>
                            <i class="fab fa-cc-visa fa-2x me-2 text-muted"></i>
                            <i class="fab fa-cc-mastercard fa-2x me-2 text-muted"></i>
                            <i class="fab fa-cc-paypal fa-2x me-2 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="bg-secondary">

            <div class="row align-items-center py-4">
                <div class="col-md-6">
                    <p class="text-muted mb-0">
                        &copy; <?= date('Y') ?> Teferet Cosmétiques. Tous droits réservés.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="/privacy" class="text-muted text-decoration-none me-3">Politique de confidentialité</a>
                    <a href="/terms" class="text-muted text-decoration-none me-3">CGV</a>
                    <a href="/legal" class="text-muted text-decoration-none">Mentions légales</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript personnalisé -->
    <script src="/assets/js/main.js"></script>
    
    <!-- JS additionnel spécifique à la page -->
    <?php if (isset($js_files)): ?>
        <?php foreach ($js_files as $js_file): ?>
            <script src="<?= $js_file ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Scripts inline -->
    <?php if (isset($inline_scripts)): ?>
        <script>
            <?= $inline_scripts ?>
        </script>
    <?php endif; ?>

    <script>
    // Scripts globaux
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion des dropdowns au hover sur desktop
        if (window.innerWidth > 992) {
            const dropdowns = document.querySelectorAll('.navbar .dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('mouseenter', function() {
                    this.querySelector('.dropdown-toggle').click();
                });
                dropdown.addEventListener('mouseleave', function() {
                    this.querySelector('.dropdown-toggle').click();
                });
            });
        }

        // Animation des alertes flash
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 150);
            }, 5000);
        });

        // Smooth scroll pour les ancres
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    });
    </script>
</body>
</html>