<?php
http_response_code(403);
// Prefer using the main layout if available
$containerClass = 'error-page';
$title = '403 - Accès refusé';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .error-wrapper { text-align:center; padding:60px 20px; }
        .error-code { font-size:6rem; color:#f5576c; }
        .error-message { font-size:1.25rem; margin-top:10px; }
        .error-actions { margin-top:20px; }
        .home-link { background:#f5576c;color:#fff;padding:10px 20px;border-radius:30px;text-decoration:none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-wrapper">
            <div class="error-code">403</div>
            <h1 class="error-message">Accès refusé</h1>
            <p>Vous n'avez pas la permission d'accéder à cette page.</p>
            <div class="error-actions">
                <a class="home-link" href="/">Retour à l'accueil</a>
            </div>
        </div>
    </div>
</body>
</html>