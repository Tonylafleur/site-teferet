<?php
// app/views/users/register.php
?>

<style>
    .register-wrapper { background-color: #f9f9f9; padding: 60px 0; }
    .form-label { font-size: 0.85rem; font-weight: 600; color: #555; }
    .register-card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
    .btn-register {
        background-color: #8b4513; /* Marron Teferet */
        color: white; padding: 12px; font-weight: bold; border: none; transition: 0.3s;
    }
    .btn-register:hover { background-color: #5e2c04; transform: scale(1.01); color:white; }
    .progress-bar-danger { background-color: #dc3545; }
    .progress-bar-warning { background-color: #ffc107; }
    .progress-bar-success { background-color: #198754; }
    .features-list i { width: 30px; color: #d4af37; }
</style>

<div class="register-wrapper">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold" style="font-family: 'Playfair Display', serif;">Rejoignez l'aventure</h2>
            <p class="text-muted">Créez votre compte pour une expérience personnalisée</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="register-card bg-white p-4 p-md-5">
                    
                    <?php if (isset($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger mb-4">
                            <?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="/user/register" id="registerForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?? '' ?>">
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">Prénom *</label>
                                <input type="text" name="first_name" class="form-control bg-light border-0 py-2" required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nom *</label>
                                <input type="text" name="last_name" class="form-control bg-light border-0 py-2" required value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control bg-light border-0 py-2" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Téléphone</label>
                                <input type="tel" name="phone" class="form-control bg-light border-0 py-2" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mot de passe *</label>
                                <input type="password" id="reg_password" name="password" class="form-control bg-light border-0 py-2" required>
                                <div class="progress mt-2" style="height: 3px;">
                                    <div id="passwordStrength" class="progress-bar" role="progressbar" style="width: 0%"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirmation *</label>
                                <input type="password" name="confirm_password" class="form-control bg-light border-0 py-2" required>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="terms" id="terms" required>
                                <label class="form-check-label small" for="terms">J'accepte les conditions d'utilisation et la politique de confidentialité.</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-register w-100 mt-4 shadow-sm">CRÉER MON COMPTE</button>
                    </form>

                    <p class="text-center mt-4 mb-0 small text-muted">
                        Déjà un compte ? <a href="/user/login" class="fw-bold text-dark">Connectez-vous</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('reg_password').addEventListener('input', function() {
        const val = this.value;
        const bar = document.getElementById('passwordStrength');
        let strength = 0;
        if(val.length >= 6) strength += 30;
        if(/[A-Z]/.test(val)) strength += 30;
        if(/[0-9]/.test(val)) strength += 40;
        
        bar.style.width = strength + '%';
        bar.className = 'progress-bar ' + (strength < 50 ? 'progress-bar-danger' : (strength < 80 ? 'progress-bar-warning' : 'progress-bar-success'));
    });
</script>