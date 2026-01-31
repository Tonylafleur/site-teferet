<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Teferet Cosmétiques</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="admin-login">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo">
                    <img src="/assets/images/logo.png" alt="Teferet Cosmétiques">
                    <h1>Teferet Cosmétiques</h1>
                </div>
                <h2>Administration</h2>
                <p>Veuillez vous connecter pour accéder au panneau d'administration</p>
            </div>

            <!-- Messages Flash -->
            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="flash-message flash-error">
                    <?= $_SESSION['flash_error']; ?>
                    <?php unset($_SESSION['flash_error']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/admin/login" class="login-form">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" id="email" name="email" required 
                           value="<?= $_POST['email'] ?? '' ?>"
                           placeholder="admin@teferet-cosmetiques.com">
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Mot de passe
                    </label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Votre mot de passe">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </button>
                </div>
            </form>

            <div class="login-footer">
                <p><a href="/"><i class="fas fa-arrow-left"></i> Retour au site</a></p>
                <p class="security-note">
                    <i class="fas fa-shield-alt"></i>
                    Accès réservé au personnel autorisé
                </p>
            </div>
        </div>
    </div>

    <script>
        // Focus sur le champ email
        document.getElementById('email').focus();
        
        // Empêcher la soumission multiple
        document.querySelector('form').addEventListener('submit', function(e) {
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connexion...';
        });
    </script>
</body>
</html>