<?php
require_once __DIR__ . '/../config/SecureSession.php';
require_once __DIR__ . '/../utils/CSRFProtection.php';
require_once __DIR__ . '/../utils/InputValidator.php';
require_once __DIR__ . '/../utils/RateLimiter.php';
require_once __DIR__ . '/../utils/SecureUpload.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class BaseController {
    protected $rateLimiter;
    protected $validator;
    protected $uploader;
    
    public function __construct() {
        $this->rateLimiter = new RateLimiter();
        $this->validator = new InputValidator();
        $this->uploader = new SecureUpload();
        
        // Initialisation de la session sécurisée
        SecureSession::start();
    }

    /**
     * Affiche une vue avec le layout principal
     * @param string $view Le chemin de la vue (ex: 'home/index')
     * @param array $data Les données à passer à la vue
     */
    protected function render($view, $data = []) {
        // Extrait les données pour qu'elles soient accessibles comme variables simples dans la vue
        // Ex: ['pageTitle' => 'Accueil'] devient $pageTitle = 'Accueil';
        extract($data);

        // Chemin vers le fichier de vue spécifique
        $viewFile = __DIR__ . '/../views/' . $view . '.php';

        if (file_exists($viewFile)) {
            // Démarre la mise en mémoire tampon (output buffering)
            ob_start();
            
            // Inclut la vue spécifique
            require $viewFile;
            
            // Récupère le contenu du tampon et le met dans la variable $content
            // C'est cette variable $content qui est affichée dans layouts/main.php
            $content = ob_get_clean();

            // Inclut le layout principal qui va envelopper le $content
            require __DIR__ . '/../views/layouts/main.php';
        } else {
            // Gestion d'erreur si la vue n'existe pas
            // Tu pourrais rediriger vers une page 404 ou afficher une erreur
            die("Vue introuvable : " . $viewFile);
        }
    }
    
    /**
     * Sanitize les données d'entrée
     */
    protected function sanitize($data, $type = 'string') {
        return $this->validator->sanitize($data, $type);
    }
    
    /**
     * Valide les données avec des règles personnalisées
     */
    protected function validateData($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? '';
            
            // Validation required
            if (strpos($rule, 'required') !== false && empty($value)) {
                $errors[$field] = "Le champ $field est obligatoire.";
                continue;
            }
            
            if (empty($value) && strpos($rule, 'required') === false) {
                continue; // Champ optionnel vide, on passe
            }
            
            // Validation email
            if (strpos($rule, 'email') !== false && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$field] = "Le champ $field doit être un email valide.";
            }
            
            // Validation numérique
            if (strpos($rule, 'numeric') !== false && !is_numeric($value)) {
                $errors[$field] = "Le champ $field doit être numérique.";
            }
            
            // Validation longueur minimale
            if (preg_match('/min:(\d+)/', $rule, $matches)) {
                $minLength = (int)$matches[1];
                if (strlen($value) < $minLength) {
                    $errors[$field] = "Le champ $field doit contenir au moins $minLength caractères.";
                }
            }
            
            // Validation longueur maximale
            if (preg_match('/max:(\d+)/', $rule, $matches)) {
                $maxLength = (int)$matches[1];
                if (strlen($value) > $maxLength) {
                    $errors[$field] = "Le champ $field ne peut pas dépasser $maxLength caractères.";
                }
            }
        }
        
        return [
            'success' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Gère l'upload de fichier sécurisé
     */
    protected function handleUpload($file, $allowedTypes = []) {
        return $this->uploader->upload($file, $allowedTypes);
    }
    
    /**
     * Rate limiting
     */
    protected function rateLimit($identifier, $maxRequests = 100, $timeWindow = 3600) {
        if (!$this->rateLimiter->check($identifier, $maxRequests, $timeWindow)) {
            $this->jsonResponse(['error' => 'Trop de requêtes'], 429);
        }
    }
    
    /**
     * Vérifie les tentatives de connexion (pour UserController)
     */
    protected function checkLoginAttempts($identifier, $maxAttempts = 5, $timeWindow = 3600) {
        return $this->rateLimiter->check($identifier, $maxAttempts, $timeWindow);
    }
    
    /**
     * Réinitialise les tentatives de connexion
     */
    protected function resetLoginAttempts($identifier) {
        // Implémentation dépendante de votre RateLimiter
        // Utiliser is_callable + call_user_func pour éviter les appels directs à une méthode potentiellement absente
        if (is_callable([$this->rateLimiter, 'resetAttempts'])) {
            call_user_func([$this->rateLimiter, 'resetAttempts'], $identifier);
            return;
        }

        // Support pour autres noms possibles de méthode dans différentes implémentations
        if (is_callable([$this->rateLimiter, 'reset'])) {
            call_user_func([$this->rateLimiter, 'reset'], $identifier);
            return;
        }

        if (is_callable([$this->rateLimiter, 'unsetAttempts'])) {
            call_user_func([$this->rateLimiter, 'unsetAttempts'], $identifier);
            return;
        }

        // Si aucune méthode disponible, journaliser un avertissement pour visibilité
        $this->logSecurityEvent("resetLoginAttempts not supported by RateLimiter for identifier: $identifier", null, 'WARNING');
    }
    
    /**
     * Obtient le nombre de tentatives restantes
     */
    protected function getRemainingAttempts($identifier) {
        if (method_exists($this->rateLimiter, 'getRemainingAttempts')) {
            return $this->rateLimiter->getRemainingAttempts($identifier);
        }
        return 0;
    }
    
    /**
     * Vérifie la connexion automatique via cookie
     * Note: Cette méthode est principalement utilisée par UserController
     */
    protected function checkRememberMe() {
        // L'implémentation complète est dans UserController
        // Cette méthode existe pour la compatibilité
    }
    
    /**
     * Réponse JSON sécurisée
     */
    protected function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        
        // Prévention contre le détournement de JSON
        echo json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
        exit;
    }
    
    /**
     * Redirection sécurisée
     */
    protected function redirect($url, $permanent = false) {
        // Validation basique de l'URL
        if (strpos($url, '://') !== false) {
            $safeUrl = filter_var($url, FILTER_SANITIZE_URL);
        } else {
            $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        }
        
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        
        header('Location: ' . $safeUrl, true, $permanent ? 301 : 302);
        exit;
    }
    
    /**
     * Redirection avec message flash
     */
    protected function redirectWithFlash($url, $message, $type = 'success') {
        SecureSession::set('flash_' . $type, $message);
        
        $this->redirect($url);
    }
    
    /**
     * Redirection avec message d'erreur
     */
    protected function redirectWithError($url, $message) {
        $this->redirectWithFlash($url, $message, 'error');
    }
    
    /**
     * Vérifie les permissions administrateur
     */
    protected function requireAdmin() {
        AuthMiddleware::requireAdmin();
    }
    
    /**
     * Vérifie l'authentification
     */
    protected function requireAuth() {
        AuthMiddleware::requireAuth();
    }
    
    /**
     * Génère un token CSRF
     */
    protected function generateCsrfToken() {
        return CSRFProtection::generateToken();
    }
    
    /**
     * Valide un token CSRF
     */
    protected function validateCsrfToken($token) {
        return CSRFProtection::validateToken($token);
    }
    
    /**
     * Vérifie si la requête est AJAX
     */
    protected function isAjaxRequest() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Retourne l'IP du client
     */
    protected function getClientIp() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        }
    }
    
    /**
     * Valide un ID numérique
     */
    protected function validateNumericId($id) {
        return is_numeric($id) && $id > 0 && filter_var($id, FILTER_VALIDATE_INT) !== false;
    }
    
    /**
     * Journalise un événement de sécurité
     */
    protected function logSecurityEvent($event, $userId = null, $level = 'INFO') {
        $logEntry = sprintf(
            "[%s] %s - IP: %s - User: %s - Event: %s" . PHP_EOL,
            date('Y-m-d H:i:s'),
            $level,
            $this->getClientIp(),
            $userId ?? 'GUEST',
            $event
        );
        
        $logFile = __DIR__ . '/../logs/security.log';
        if (!is_dir(dirname($logFile))) {
            mkdir(dirname($logFile), 0755, true);
        }
        
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Valide un email
     */
    protected function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Valide une URL
     */
    protected function validateUrl($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}
?>