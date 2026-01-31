<header class="admin-header-nav">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <!-- Logo -->
        <div class="logo">
            <a href="/admin/dashboard" class="text-decoration-none text-dark fw-bold fs-4">
                Teferet Admin
            </a>
        </div>

        <!-- Menu Utilisateur -->
        <div class="user-menu d-flex align-items-center gap-3">
            <!-- Notifications (Exemple) -->
            <a href="#" class="text-secondary position-relative">
                <i class="fas fa-bell"></i>
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
            </a>

            <!-- Profil Utilisateur (C'est ici que ça plantait) -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                        <!-- Initiale ou icône par défaut -->
                        <?= strtoupper(substr($_SESSION['user']['first_name'] ?? 'A', 0, 1)) ?>
                    </div>
                    <span>
                        <!-- Affichage sécurisé du nom -->
                        <?= htmlspecialchars($_SESSION['user']['first_name'] ?? 'Administrateur') ?>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end text-small shadow" aria-labelledby="dropdownUser1">
                    <li><a class="dropdown-item" href="/account">Mon Profil</a></li>
                    <li><a class="dropdown-item" href="#">Paramètres</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="/auth/logout">Déconnexion</a></li>
                </ul>
            </div>
        </div>
    </div>
</header>

<style>
    .admin-header-nav {
        background: white;
        padding: 0.8rem 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1000;
        padding-left: 260px; /* Largeur de la sidebar */
    }
    /* Ajustement mobile */
    @media (max-width: 768px) {
        .admin-header-nav { padding-left: 1rem; }
    }
</style>