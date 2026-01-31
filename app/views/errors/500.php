<?php
http_response_code(500);
$title = '500 - Erreur interne du serveur';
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
        .error-code { font-size:6rem; color:#333; }
        .error-message { font-size:1.25rem; margin-top:10px; }
        .home-link { background:#f5576c;color:#fff;padding:10px 20px;border-radius:30px;text-decoration:none; }
        .log-hint { margin-top:16px; color:#666; font-size:0.95rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-wrapper">
            <div class="error-code">500</div>
            <h1 class="error-message">Erreur interne du serveur</h1>
            <p>Un problème est survenu sur le serveur. Nos équipes ont été prévenues.</p>
            <p class="log-hint">Si le problème persiste, vérifiez les journaux du serveur dans `logs/` ou contactez l'administrateur.</p>
            <div style="margin-top:20px;">
                <a class="home-link" href="/">Retour à l'accueil</a>
            </div>
        </div>
    </div>
</body>
</html>