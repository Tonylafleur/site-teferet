<?php
class Router {
    private $routes = [];
    private $currentRoute = null;

    public function __construct() {
        $this->initializeRoutes();
    }

    private function initializeRoutes() {
        // Routes publiques
        $this->routes = [
            // Page d'accueil
            'GET:/' => ['HomeController', 'index'],
            
            // Actualité
            'GET:/about' => ['HomeController', 'about'],
            'GET:/team' => ['HomeController', 'team'],
            
            // Services
            'GET:/services' => ['HomeController', 'services'],
            'GET:/services/production' => ['HomeController', 'production'],
            'GET:/services/formation' => ['HomeController', 'formation'],
            
            // Produits
            'GET:/products' => ['ProductController', 'index'],
            'GET:/products/search' => ['ProductController', 'search'],
            'GET:/products/category/(\d+)' => ['ProductController', 'byCategory'],
            'GET:/products/(\d+)' => ['ProductController', 'show'],
            'GET:/products/(\d+)/download-instructions' => ['ProductController', 'downloadInstructions'],
            
            // Boutiques
            'GET:/boutiques' => ['ShopController', 'index'],
            'GET:/boutiques/(\d+)' => ['ShopController', 'show'],
            
            // Panier
            'GET:/cart' => ['CartController', 'index'],
            'POST:/cart/add' => ['CartController', 'add'],
            'POST:/cart/update' => ['CartController', 'update'],
            'POST:/cart/remove' => ['CartController', 'remove'],
            'POST:/cart/clear' => ['CartController', 'clear'],
            
            // Commandes
            'GET:/order/checkout' => ['OrderController', 'checkout'],
            'POST:/order/place' => ['OrderController', 'place'],
            'GET:/order/confirmation/(\d+)' => ['OrderController', 'confirmation'],
            'GET:/order/track' => ['OrderController', 'track'],
            'POST:/order/validate/(\d+)' => ['OrderController', 'validate'],
            'POST:/order/cancel/(\d+)' => ['OrderController', 'cancel'],
            'POST:/order/delete/(\d+)' => ['OrderController', 'delete'],
            
            // Utilisateurs
            'GET:/user/register' => ['UserController', 'registerForm'],
            'POST:/user/register' => ['UserController', 'register'],
            'GET:/user/login' => ['UserController', 'loginForm'],
            'POST:/user/login' => ['UserController', 'login'],
            'GET:/user/logout' => ['UserController', 'logout'],
            'GET:/user/profile' => ['UserController', 'profile'],
            'POST:/user/profile/update' => ['UserController', 'updateProfile'],
            'GET:/user/orders' => ['UserController', 'orders'],
            'GET:/user/orders/(\d+)' => ['UserController', 'orderDetails'],
            
            // Langue et devise
            'POST:/change-language' => ['LanguageController', 'change'],
            'POST:/change-currency' => ['CurrencyController', 'change'],
            
            // Contact
            'GET:/contact' => ['ContactController', 'index'],
            'POST:/contact/send' => ['ContactController', 'send'],
            
            // Pages statiques
            'GET:/privacy-policy' => ['PageController', 'privacyPolicy'],
            'GET:/terms-of-service' => ['PageController', 'termsOfService'],
            'GET:/shipping-policy' => ['PageController', 'shippingPolicy'],
            'GET:/return-policy' => ['PageController', 'returnPolicy'],
            
            // Routes d'administration
            'GET:/admin' => ['AdminController', 'dashboard'],
            'GET:/admin/login' => ['AdminController', 'loginForm'],
            'POST:/admin/login' => ['AdminController', 'login'],
            'GET:/admin/logout' => ['AdminController', 'logout'],
            
            // Gestion des produits (Admin)
            'GET:/admin/products' => ['AdminProductController', 'index'],
            'GET:/admin/products/create' => ['AdminProductController', 'createForm'],
            'POST:/admin/products/create' => ['AdminProductController', 'create'],
            'GET:/admin/products/(\d+)/edit' => ['AdminProductController', 'editForm'],
            'POST:/admin/products/(\d+)/update' => ['AdminProductController', 'update'],
            'POST:/admin/products/(\d+)/delete' => ['AdminProductController', 'delete'],
            'POST:/admin/products/(\d+)/toggle' => ['AdminProductController', 'toggleStatus'],
            'POST:/admin/products/upload-image' => ['AdminProductController', 'uploadImage'],
            
            // Gestion des catégories (Admin)
            'GET:/admin/categories' => ['AdminCategoryController', 'index'],
            'POST:/admin/categories/create' => ['AdminCategoryController', 'create'],
            'POST:/admin/categories/(\d+)/update' => ['AdminCategoryController', 'update'],
            'POST:/admin/categories/(\d+)/delete' => ['AdminCategoryController', 'delete'],
            
            // Gestion des commandes (Admin)
            'GET:/admin/orders' => ['AdminOrderController', 'index'],
            'GET:/admin/orders/(\d+)' => ['AdminOrderController', 'show'],
            'POST:/admin/orders/(\d+)/update-status' => ['AdminOrderController', 'updateStatus'],
            'POST:/admin/orders/(\d+)/validate' => ['AdminOrderController', 'validate'],
            'POST:/admin/orders/(\d+)/cancel' => ['AdminOrderController', 'cancel'],
            'POST:/admin/orders/(\d+)/delete' => ['AdminOrderController', 'delete'],
            
            // Gestion des utilisateurs (Admin)
            'GET:/admin/users' => ['AdminUserController', 'index'],
            'GET:/admin/users/(\d+)' => ['AdminUserController', 'show'],
            'POST:/admin/users/(\d+)/toggle' => ['AdminUserController', 'toggleStatus'],
            
            // Statistiques et rapports (Admin)
            'GET:/admin/statistics' => ['AdminController', 'statistics'],
            'GET:/admin/reports/sales' => ['AdminController', 'salesReport'],
            'GET:/admin/reports/products' => ['AdminController', 'productsReport'],
            
            // API Routes pour AJAX
            'GET:/api/products' => ['ApiController', 'getProducts'],
            'GET:/api/products/(\d+)' => ['ApiController', 'getProduct'],
            'POST:/api/cart/add' => ['ApiController', 'addToCart'],
            'GET:/api/cart' => ['ApiController', 'getCart'],
            'POST:/api/currency/convert' => ['ApiController', 'convertCurrency'],
            
            // Paiements
            'POST:/payment/process' => ['PaymentController', 'process'],
            'GET:/payment/success' => ['PaymentController', 'success'],
            'GET:/payment/cancel' => ['PaymentController', 'cancel'],
            'POST:/payment/webhook' => ['PaymentController', 'webhook'],
            
            // Gestion des fichiers
            'GET:/download/file/(.+)' => ['FileController', 'download'],
            
            // Route pour les erreurs 404
            'GET:/404' => ['ErrorController', 'notFound'],
        ];
    }

    public function route($method, $uri) {
        // Nettoyer l'URI
        $uri = $this->cleanUri($uri);
        
        // Chercher une correspondance exacte d'abord
        $routeKey = $method . ':' . $uri;
        if (isset($this->routes[$routeKey])) {
            $this->currentRoute = $this->routes[$routeKey];
            return $this->executeRoute($this->currentRoute);
        }
        
        // Chercher une correspondance avec paramètres
        foreach ($this->routes as $route => $handler) {
            list($routeMethod, $routePattern) = explode(':', $route, 2);
            
            if ($routeMethod === $method) {
                // Convertir le pattern en regex
                $regex = $this->patternToRegex($routePattern);
                
                if (preg_match($regex, $uri, $matches)) {
                    array_shift($matches); // Retirer la correspondance complète
                    $this->currentRoute = $handler;
                    return $this->executeRoute($this->currentRoute, $matches);
                }
            }
        }
        
        // Aucune route trouvée
        $this->handleNotFound();
    }

    private function cleanUri($uri) {
        // Retirer les paramètres de query string
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // Retirer le slash final
        $uri = rtrim($uri, '/');
        
        // S'assurer qu'il y a un slash au début
        if (empty($uri) || $uri[0] !== '/') {
            $uri = '/' . $uri;
        }
        
        return $uri;
    }

    private function patternToRegex($pattern) {
        // Échapper les slashes
        $pattern = preg_quote($pattern, '#');
        
        // Remplacer les paramètres par des groupes de capture
        $pattern = str_replace(
            ['\(', '\)', '\\\d\+', '\\\.\+'],
            ['(', ')', '\d+', '.+'],
            $pattern
        );
        
        return '#^' . $pattern . '$#';
    }

    private function executeRoute($route, $params = []) {
        list($controllerName, $methodName) = $route;
        
        // Vérifier si le contrôleur existe
        $controllerFile = 'app/controllers/' . $controllerName . '.php';
        if (!file_exists($controllerFile)) {
            $this->handleNotFound();
            return;
        }
        
        require_once $controllerFile;
        
        // Vérifier si la classe existe
        if (!class_exists($controllerName)) {
            $this->handleNotFound();
            return;
        }
        
        // Instancier le contrôleur
        $controller = new $controllerName();
        
        // Vérifier si la méthode existe
        if (!method_exists($controller, $methodName)) {
            $this->handleNotFound();
            return;
        }
        
        // Appeler la méthode avec les paramètres
        call_user_func_array([$controller, $methodName], $params);
    }

    private function handleNotFound() {
        http_response_code(404);
        require_once 'app/views/errors/404.php';
        exit;
    }

    public function getCurrentRoute() {
        return $this->currentRoute;
    }

    public function generateUrl($route, $params = []) {
        /** @psalm-suppress UndefinedConstant */
        $siteUrl = defined('SITE_URL') ? constant('SITE_URL') : ($_ENV['APP_URL'] ?? 'http://localhost');
        $baseUrl = rtrim($siteUrl, '/');
        
        foreach ($this->routes as $pattern => $handler) {
            list($method, $path) = explode(':', $pattern, 2);
            
            if ($handler[0] === $route[0] && $handler[1] === $route[1]) {
                // Remplacer les paramètres dans le chemin
                $url = $path;
                foreach ($params as $key => $value) {
                    $url = str_replace("($key)", $value, $url);
                    $url = str_replace("(\d+)", $value, $url, $count);
                    if ($count > 0) break;
                }
                
                return $baseUrl . $url;
            }
        }
        
        return $baseUrl . '/404';
    }
}

// Fonctions helper pour faciliter l'utilisation du router

function route($name, $params = []) {
    global $router;
    return $router->generateUrl($name, $params);
}

function redirect($url, $permanent = false) {
    if ($permanent) {
        header('HTTP/1.1 301 Moved Permanently');
    }
    header('Location: ' . $url);
    exit;
}

function isCurrentRoute($controller, $method = null) {
    global $router;
    $current = $router->getCurrentRoute();
    
    if ($current === null) return false;
    
    if ($method === null) {
        return $current[0] === $controller;
    }
    
    return $current[0] === $controller && $current[1] === $method;
}

// Initialisation du router
$router = new Router();
?>