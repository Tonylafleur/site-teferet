<?php
// app/views/users/login.php
?>

<style>
    /* Styles spécifiques à la page de connexion */
    .login-wrapper {
        background-color: #f9f9f9;
        min-height: 80vh;
        display: flex;
        align-items: center;
    }
    .auth-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .auth-header {
        margin-bottom: 2rem;
        text-align: center;
    }
    .auth-header h1 {
        font-family: 'Playfair Display', serif;
        color: #2c3e50;
        font-weight: 700;
    }
    .form-control:focus {
        border-color: #d4af37; /* Doré Teferet */
        box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
    }
    .btn-login {
        background-color: #2c3e50;
        border-color: #2c3e50;
        color: white;
        font-weight: 600;
        padding: 12px;
        transition: all 0.3s;
    }
    .btn-login:hover {
        background-color: #1a252f;
        transform: translateY(-2px);
        color: white;
    }
    .benefits-column {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
    }
</style>

<div class="login-wrapper py-5">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-lg-10">
                <div class="row shadow-lg rounded-3 overflow-hidden bg-white">
                    <!-- Formulaire -->
                    <div class="col-lg-6 p-5">
                        <div class="auth-header">
                            <h1 class="h3">Connexion</h1>
                            <p class="text-muted">Heureux de vous revoir !</p>
                        </div>

                        <?php if (isset($_SESSION['flash_error'])): ?>
                            <div class="alert alert-danger py-2 small">
                                <i class="fas fa-exclamation-circle me-1"></i><?= $_SESSION['flash_error']; ?>
                                <?php unset($_SESSION['flash_error']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($_SESSION['flash_success'])): ?>
                            <div class="alert alert-success py-2 small">
                                <i class="fas fa-check me-1"></i><?= $_SESSION['flash_success']; ?>
                                <?php unset($_SESSION['flash_success']); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="/user/login" id="loginForm">
                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?? '' ?>">
                            <input type="hidden" name="redirect" value="<?= htmlspecialchars($_GET['redirect'] ?? '') ?>">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Email</label>
                                <input type="email" id="email" name="email" class="form-control" required 
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                <div class="text-danger small mt-1" id="emailError"></div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label small fw-bold text-uppercase text-muted">Mot de passe</label>
                                    <a href="/user/forgot-password" class="small text-decoration-none" style="color: #d4af37;">Oublié ?</a>
                                </div>
                                <div class="input-group">
                                    <input type="password" id="password" name="password" class="form-control border-end-0" required>
                                    <button type="button" class="btn btn-outline-light border border-start-0 text-muted" onclick="togglePassword('password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="text-danger small mt-1" id="passwordError"></div>
                            </div>

                            <div class="form-check mb-4">
                                <input type="checkbox" class="form-check-input" name="remember" id="remember" value="1">
                                <label class="form-check-label small text-muted" for="remember">Rester connecté</label>
                            </div>

                            <button type="submit" class="btn btn-login w-100 mb-4" id="submitBtn">
                                SE CONNECTER
                            </button>

                            <div class="text-center small">
                                Pas encore de compte ? 
                                <a href="/user/register" class="fw-bold text-decoration-none" style="color: #2c3e50;">Créer un compte</a>
                            </div>
                        </form>
                    </div>

                    <!-- Colonne Droite (Image/Pub) -->
                    <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-center p-5 benefits-column">
                        <div class="text-center">
                            <i class="fas fa-leaf fa-3x mb-4" style="color: #d4af37;"></i>
                            <h3 class="mb-4">Naturellement vôtre</h3>
                            <p class="lead fs-6 mb-4 opacity-75">
                                Accédez à votre espace personnel pour suivre vos commandes, gérer vos favoris et profiter de nos offres exclusives sur les savons naturels.
                            </p>
                            <div class="d-flex justify-content-center gap-3 mt-4">
                                <div class="text-center">
                                    <i class="fas fa-truck mb-2"></i><br>
                                    <small>Suivi</small>
                                </div>
                                <div class="text-center">
                                    <i class="fas fa-heart mb-2"></i><br>
                                    <small>Favoris</small>
                                </div>
                                <div class="text-center">
                                    <i class="fas fa-gift mb-2"></i><br>
                                    <small>Fidélité</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = event.currentTarget.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>