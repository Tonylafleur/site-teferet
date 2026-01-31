<?php
// app/views/contact/index.php
?>

<!-- Header avec image de fond -->
<div class="position-relative py-5 mb-5 bg-dark text-white">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('/assets/images/contact-bg.jpg') center/cover; opacity: 0.4;"></div>
    <div class="container position-relative py-5 text-center">
        <h1 class="display-4 fw-bold" style="font-family: 'Playfair Display', serif;">Contactez-nous</h1>
        <p class="lead mb-0">Notre équipe est à votre écoute pour vous conseiller.</p>
    </div>
</div>

<div class="container pb-5">
    
    <!-- Affichage des messages Flash -->
    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= $_SESSION['flash_success'] ?>
            <?php unset($_SESSION['flash_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?= $_SESSION['flash_error'] ?>
            <?php unset($_SESSION['flash_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-5">
        <!-- Colonne Info -->
        <div class="col-lg-5">
            <div class="pe-lg-4">
                <h2 class="h3 mb-4 fw-bold" style="color: var(--primary-brown);">Nos Coordonnées</h2>
                <p class="text-muted mb-4">Besoin d'un conseil sur nos savons ou d'une information sur votre commande ? N'hésitez pas à nous écrire.</p>
                
                <div class="d-flex mb-4">
                    <div class="icon-box bg-light text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="fw-bold mb-1">Notre Atelier</h5>
                        <p class="text-muted mb-0">123 Rue des Artisans<br>75000 Paris, France</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="icon-box bg-light text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="fw-bold mb-1">Téléphone</h5>
                        <p class="text-muted mb-0">+33 1 23 45 67 89</p>
                        <small class="text-muted">Du Lundi au Vendredi, 9h-18h</small>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="icon-box bg-light text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="fw-bold mb-1">Email</h5>
                        <p class="text-muted mb-0">contact@teferet-cosmetiques.fr</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonne Formulaire -->
        <div class="col-lg-7">
            <div class="bg-white p-4 p-md-5 rounded shadow-sm border">
                <h2 class="h3 mb-4 fw-bold">Envoyez-nous un message</h2>
                
                <form action="/contact" method="POST">
                    <!-- Token CSRF indispensable -->
                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?? '' ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nom complet *</label>
                            <input type="text" class="form-control" id="name" name="name" required placeholder="Votre nom">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required placeholder="votre@email.com">
                        </div>
                        <div class="col-12">
                            <label for="subject" class="form-label">Sujet *</label>
                            <input type="text" class="form-control" id="subject" name="subject" required placeholder="L'objet de votre demande">
                        </div>
                        <div class="col-12">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Comment pouvons-nous vous aider ?"></textarea>
                        </div>
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-dark w-100 py-3 text-uppercase fw-bold">
                                <i class="fas fa-paper-plane me-2"></i> Envoyer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>