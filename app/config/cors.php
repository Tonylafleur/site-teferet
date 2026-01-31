<?php
/**
 * Configuration CORS (Cross-Origin Resource Sharing)
 * Sécurise les requêtes cross-origin pour l'API
 */

class CORS {
    private $allowedOrigins;
    private $allowedMethods;
    private $allowedHeaders;
    private $allowCredentials;
    
    public function __construct() {
        // Domaines autorisés (à adapter selon l'environnement)
        $this->allowedOrigins = [
            'http://localhost:3000',
            'http://127.0.0.1:3000',
            'https://teferet.com',
            'https://www.teferet.com'
        ];
        
        // Méthodes HTTP autorisées
        $this->allowedMethods = [
            'GET',
            'POST',
            'PUT',
            'DELETE',
            'OPTIONS',
            'PATCH'
        ];
        
        // En-têtes autorisés
        $this->allowedHeaders = [
            'Content-Type',
            'Authorization',
            'X-Requested-With',
            'X-CSRF-Token',
            'Accept',
            'Origin'
        ];
        
        $this->allowCredentials = true;
    }
    
    /**
     * Appliquer les en-têtes CORS
     */
    public function applyHeaders() {
        // Récupérer l'origine de la requête
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        
        // Vérifier si l'origine est autorisée
        if (in_array($origin, $this->allowedOrigins)) {
            header("Access-Control-Allow-Origin: $origin");
        } else {
            // En production, vous pouvez choisir de ne pas autoriser les origines non listées
            header("Access-Control-Allow-Origin: " . $this->allowedOrigins[0]);
        }
        
        // Autoriser les credentials
        if ($this->allowCredentials) {
            header('Access-Control-Allow-Credentials: true');
        }
        
        // Gérer les requêtes preflight OPTIONS
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            header('Access-Control-Allow-Methods: ' . implode(', ', $this->allowedMethods));
            header('Access-Control-Allow-Headers: ' . implode(', ', $this->allowedHeaders));
            header('Access-Control-Max-Age: 86400'); // Cache pour 24 heures
            exit(0);
        }
        
        // En-têtes pour les requêtes normales
        header('Access-Control-Allow-Methods: ' . implode(', ', $this->allowedMethods));
        header('Access-Control-Allow-Headers: ' . implode(', ', $this->allowedHeaders));
        
        // Sécurité supplémentaire
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
    }
    
    /**
     * Configurer CORS pour des routes spécifiques
     */
    public function setupForAPI() {
        $this->applyHeaders();
        
        // Forcer le Content-Type pour l'API
        if (strpos($_SERVER['REQUEST_URI'], '/api/') !== false) {
            header('Content-Type: application/json; charset=utf-8');
        }
    }
    
    /**
     * Vérifier si une origine est autorisée
     */
    public function isOriginAllowed($origin) {
        return in_array($origin, $this->allowedOrigins);
    }
    
    /**
     * Ajouter une origine autorisée
     */
    public function addAllowedOrigin($origin) {
        if (!in_array($origin, $this->allowedOrigins)) {
            $this->allowedOrigins[] = $origin;
        }
    }
}

// Application automatique des en-têtes CORS pour les requêtes API
if (php_sapi_name() !== 'cli') {
    $cors = new CORS();
    $cors->setupForAPI();
}
?>