<?php
http_response_code(404);
$title = '404 - Page non trouvée';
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
        .error-code { font-size:6rem; color:#ffd6e7; }
        .error-message { font-size:1.25rem; margin-top:10px; }
        .search-box { margin-top:20px; }
        .home-link { background:#fff;color:#f5576c;padding:10px 20px;border-radius:30px;text-decoration:none;border:2px solid #f5576c; }
        input.search-input { padding:10px; width:320px; max-width:90%; border:1px solid #ddd; border-radius:6px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-wrapper">
            <div class="error-code">404</div>
            <h1 class="error-message">Page non trouvée</h1>
            <p>La page demandée est introuvable ou a été déplacée.</p>

            <div class="search-box">
                <form action="/products/search" method="get">
                    <input class="search-input" type="text" name="q" placeholder="Rechercher un produit...">
                    <button type="submit" class="home-link" style="margin-left:8px;">Rechercher</button>
                </form>
            </div>

            <div style="margin-top:20px;">
                <a class="home-link" href="/">Retour à l'accueil</a>
            </div>
        </div>
    </div>
</body>
</html>