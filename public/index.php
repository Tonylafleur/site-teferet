<?php
/**
 * Point d'entrée principal - Teferet Cosmétiques
 * 
 * @package Teferet
 * @version 1.0.0
 */

// =============================================================================
// CONFIGURATION INITIALE ET SÉCURITÉ
// =============================================================================

// Activer l'affichage des erreurs en développement
if (!isset($_ENV['APP_ENV']) || $_ENV['APP_ENV'] === 'development') {
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    error_reporting(E_ALL);
}

// Chemin du log d'erreurs
ini_set('error_log', __DIR__ . '/../logs/php_errors.log');

// Headers de sécurité
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// =============================================================================
// CHARGEMENT DES DÉPENDANCES
// =============================================================================

// Charger l'autoloader Composer
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die('Veuillez exécuter "composer install" pour installer les dépendances.');
}
require_once $autoloadPath;

// Charger les helpers du projet (fonctions utilitaires)
$helpers = __DIR__ . '/../app/utils/helpers.php';
if (file_exists($helpers)) {
    require_once $helpers;
}

// =============================================================================
// GESTION DES ERREURS ET LOGS
// =============================================================================

$log = null;
try {
    if (class_exists('Monolog\Logger')) {
        $logClass = 'Monolog\\Logger';
        $log = new $logClass('teferet');
        if ($log && class_exists('Monolog\Handler\StreamHandler')) {
            $handlerClass = 'Monolog\\Handler\\StreamHandler';
            $handler = new $handlerClass(__DIR__ . '/../logs/app.log', 100);
            $log->pushHandler($handler);
        }
    }
} catch (Exception $e) {
    error_log('Erreur initialisation Logger: ' . $e->getMessage());
}

// =============================================================================
// CONFIGURATION DE L'APPLICATION
// =============================================================================

$config = [];

try {
    if (class_exists('Dotenv\Dotenv')) {
        $dotenvClass = 'Dotenv\\Dotenv';
        $dotenv = $dotenvClass::createImmutable(__DIR__ . '/../');
        if ($dotenv && method_exists($dotenv, 'load')) {
            $dotenv->load();
            if (method_exists($dotenv, 'safeLoad')) {
                $dotenv->safeLoad();
            }
        }
    }
    
    $configPath = __DIR__ . '/../app/config/config.php';
    if (file_exists($configPath)) {
        $config = require_once $configPath;
    } else {
        $config = [
            'app' => [
                'name' => $_ENV['APP_NAME'] ?? 'Teferet Cosmétiques',
                'env' => $_ENV['APP_ENV'] ?? 'development',
                'url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
                'timezone' => 'Europe/Paris'
            ],
            'session' => [
                'name' => 'teferet_cosmetiques',
                'lifetime' => 7200,
                'path' => '/',
                'domain' => '',
                'secure' => false,
                'httponly' => true
            ]
        ];
    }
    
} catch (Exception $e) {
    error_log('Erreur chargement configuration: ' . $e->getMessage());
}

// =============================================================================
// CONFIGURATION SERVEUR
// =============================================================================

date_default_timezone_set($config['app']['timezone'] ?? 'Europe/Paris');

session_name($config['session']['name'] ?? 'teferet_cosmetiques');
session_set_cookie_params([
    'lifetime' => $config['session']['lifetime'] ?? 7200,
    'path' => $config['session']['path'] ?? '/',
    'domain' => $config['session']['domain'] ?? '',
    'secure' => $config['session']['secure'] ?? false,
    'httponly' => $config['session']['httponly'] ?? true,
    'samesite' => 'Lax'
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// TEMPORAIRE : Simuler un admin connecté pour le développement si nécessaire
// if (!isset($_SESSION['user'])) {
//     $_SESSION['user'] = ['id' => 1, 'first_name' => 'Admin', 'role' => 'admin'];
// }

// =============================================================================
// ROUTAGE PRINCIPAL
// =============================================================================

try {
    $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $requestMethod = $_SERVER['REQUEST_METHOD'];
    
    routeRequest($requestUri, $requestMethod, $config, $log);
    
} catch (Exception $e) {
    handleError($e, $log, $config['app']['env'] ?? 'production');
}

// =============================================================================
// FONCTIONS DE ROUTAGE ET AFFICHAGE
// =============================================================================

/**
 * Route la requête vers le contrôleur approprié
 */
function routeRequest($uri, $method, $config, $log) {
    // Nettoyer l'URI
    $uri = trim($uri, '/');
    
    // Gestion des paramètres GET (?id=1)
    if (strpos($uri, '?') !== false) {
        $uri = substr($uri, 0, strpos($uri, '?'));
    }

    // Définition des routes
    $routes = [
        // --- FRONT-END ---
        ''          => ['controller' => 'Home',    'method' => 'index',   'view' => 'home/index'],
        'accueil'   => ['controller' => 'Home',    'method' => 'index',   'view' => 'home/index'],
        'about'     => ['controller' => 'Home',    'method' => 'about',   'view' => 'home/about'],
        'contact'   => ['controller' => 'Home',    'method' => 'contact', 'view' => 'home/contact'],
        'blog'      => ['controller' => 'Blog',    'method' => 'index',   'view' => 'blog/index'],
        
        // Boutique & Produits
        'produits'  => ['controller' => 'Product', 'method' => 'index',   'view' => 'shops/index'],
        'produit'   => ['controller' => 'Product', 'method' => 'show',    'view' => 'products/show'],
        'boutiques' => ['controller' => 'Shop',    'method' => 'index',   'view' => 'shops/index'],
        
        // Panier
        'cart'      => ['controller' => 'Cart',    'method' => 'index',   'view' => 'cart/index'],
        'cart/add'  => ['controller' => 'Cart',    'method' => 'add',     'view' => 'cart/index'], // POST

        // --- AUTHENTIFICATION ---
        'auth/login'    => ['controller' => 'User', 'method' => 'login',    'view' => 'user/login'],
        'user/login'    => ['controller' => 'User', 'method' => 'login',    'view' => 'user/login'],
        'auth/logout'   => ['controller' => 'User', 'method' => 'logout',   'view' => 'home/index'],
        'user/register' => ['controller' => 'User', 'method' => 'register', 'view' => 'user/register'],
        'auth/register' => ['controller' => 'User', 'method' => 'register', 'view' => 'user/register'],

        // --- ADMINISTRATION ---
        'admin'                 => ['controller' => 'Admin', 'method' => 'dashboard', 'view' => 'admin/dashboard'],
        'admin/dashboard'       => ['controller' => 'Admin', 'method' => 'dashboard', 'view' => 'admin/dashboard'],
        'admin/statistics'      => ['controller' => 'Admin', 'method' => 'statistics', 'view' => 'admin/statistics'],

        // Admin - Produits (CRUD)
        'admin/products'        => ['controller' => 'Admin', 'method' => 'products', 'view' => 'admin/products'],
        'admin/products/create' => ['controller' => 'Admin', 'method' => 'create',   'view' => 'products/create'],
        'admin/products/store'  => ['controller' => 'Admin', 'method' => 'create',   'view' => 'products/create'], 
        'admin/products/edit'   => ['controller' => 'Admin', 'method' => 'edit',     'view' => 'products/edit'],
        'admin/products/update' => ['controller' => 'Admin', 'method' => 'edit',     'view' => 'products/edit'], 
        'admin/products/delete' => ['controller' => 'Admin', 'method' => 'delete',   'view' => 'admin/products'],      
        
        // Admin - Commandes
        'admin/orders'          => ['controller' => 'Admin', 'method' => 'orders',       'view' => 'admin/orders'],
        'admin/orders/details'  => ['controller' => 'Admin', 'method' => 'orderDetails', 'view' => 'admin/order_details'],

        // GESTION DES CATÉGORIES
        'admin/categories'        => ['controller' => 'Admin', 'method' => 'categories', 'view' => 'admin/categories'],
        'admin/categories/create' => ['controller' => 'Admin', 'method' => 'createCategory', 'view' => 'categories/create'],
        'admin/categories/store'  => ['controller' => 'Admin', 'method' => 'createCategory', 'view' => 'categories/create'],
        'admin/categories/edit'   => ['controller' => 'Admin', 'method' => 'editCategory',   'view' => 'categories/edit'],
        'admin/categories/update' => ['controller' => 'Admin', 'method' => 'editCategory',   'view' => 'categories/edit'],
        'admin/categories/delete' => ['controller' => 'Admin', 'method' => 'deleteCategory', 'view' => 'admin/categories'],

        // GESTION DES UTILISATEURS
        'admin/users'             => ['controller' => 'Admin', 'method' => 'users',      'view' => 'admin/users'],
        'admin/users/store'       => ['controller' => 'Admin', 'method' => 'createUser', 'view' => 'users/create'],
        'admin/users/create'      => ['controller' => 'Admin', 'method' => 'createUser', 'view' => 'users/create'],
        'admin/users/delete'      => ['controller' => 'Admin', 'method' => 'deleteUser', 'view' => 'admin/users'],
        'admin/users/toggle'      => ['controller' => 'Admin', 'method' => 'toggleUser', 'view' => 'admin/users'],

    ];
    
    // Trouver la route correspondante
    $route = $routes[$uri] ?? null;
    
    if ($route) {
        $tried = false;
        $namespaceController = "Teferet\\Controllers\\{$route['controller']}Controller";
        $legacyController = "{$route['controller']}Controller";

        // Charger explicitement le fichier
        $legacyFile = __DIR__ . '/../app/controllers/' . $route['controller'] . 'Controller.php';
        if (file_exists($legacyFile)) {
            require_once $legacyFile;
        }

        $candidates = [$namespaceController, $legacyController];

        foreach ($candidates as $controllerClass) {
            if (class_exists($controllerClass)) {
                $tried = true;
                try {
                    $ref = new ReflectionClass($controllerClass);
                    if ($ref->getConstructor() && $ref->getConstructor()->getNumberOfParameters() >= 2) {
                        $controller = $ref->newInstance($config, $log);
                    } else {
                        $controller = $ref->newInstance();
                    }

                    if (method_exists($controller, $route['method'])) {
                        call_user_func([$controller, $route['method']]);
                        return;
                    }
                } catch (Throwable $e) {
                    $msg = 'Erreur contrôleur: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine();
                    error_log('[ERROR] ' . $msg);
                }
            }
        }

        // Fallback: Si aucun contrôleur, afficher la vue directement
        displayView($route['view'], $config, $log);
        return;
    }
    
    // Route non trouvée - 404
    display404Page($config);
}

/**
 * Affiche une vue directement (fallback)
 */
function displayView($viewPath, $config, $log) {
    $viewFile = __DIR__ . '/../app/views/' . $viewPath . '.php';
    
    if (file_exists($viewFile)) {
        // Variables par défaut pour les vues
        $data = [
            'config' => $config,
            'pageTitle' => $config['app']['name'],
            'currentUrl' => $_SERVER['REQUEST_URI'] ?? '/'
        ];
        extract($data);
        
        // Initialisations pour éviter les "Undefined variable"
        if (!isset($featuredProducts)) $featuredProducts = [];
        if (!isset($newProducts)) $newProducts = [];
        if (!isset($popularProducts)) $popularProducts = [];
        if (!isset($categories)) $categories = [];
        if (!isset($products)) $products = [];

        include $viewFile;
    } else {
        display404Page($config);
    }
}

/**
 * Affiche la page de maintenance
 */
function displayMaintenancePage() {
    http_response_code(503);
    echo "<h1>Maintenance en cours</h1>";
}

/**
 * Affiche la page 404
 */
function display404Page($config) {
    http_response_code(404);
    
    // Si une vue 404 personnalisée existe, l'utiliser
    $view404 = __DIR__ . '/../app/views/errors/404.php';
    if (file_exists($view404)) {
        include $view404;
        return;
    }

    // Sinon affichage par défaut
    echo <<<HTML
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Page non trouvée</title>
        <style>
            body { font-family: sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; background: #f8f9fa; }
            .container { text-align: center; }
            h1 { font-size: 4rem; color: #e74c3c; margin-bottom: 1rem; }
            a { color: #3498db; text-decoration: none; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>404</h1>
            <p>Page non trouvée.</p>
            <a href="/">Retour à l'accueil</a>
        </div>
    </body>
    </html>
    HTML;
}

/**
 * Gère les erreurs globales
 */
function handleError($exception, $log, $environment) {
    http_response_code(500);
    if ($environment === 'development') {
        echo "<h1>Erreur</h1><p>" . htmlspecialchars($exception->getMessage()) . "</p>";
    } else {
        echo "<h1>Erreur serveur</h1><p>Une erreur est survenue.</p>";
    }
}

// Fermeture session
if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}
?>