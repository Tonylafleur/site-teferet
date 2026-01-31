<?php
require_once __DIR__ . '/../utils/RateLimiter.php';

class RateLimitMiddleware {
    private static $rateLimiter;
    
    /**
     * Initialiser le rate limiter
     */
    public static function init() {
        if (self::$rateLimiter === null) {
            self::$rateLimiter = new RateLimiter();
        }
    }
    
    /**
     * Appliquer le rate limiting
     */
    public static function apply($identifier, $maxRequests = 100, $timeWindow = 3600) {
        self::init();
        
        if (!self::$rateLimiter->check($identifier, $maxRequests, $timeWindow)) {
            self::logSecurityEvent("Rate limit dépassé: $identifier", null, 'WARNING');
            
            if (self::isAjaxRequest()) {
                http_response_code(429);
                header('Content-Type: application/json');
                header('Retry-After: ' . $timeWindow);
                echo json_encode([
                    'error' => 'Trop de requêtes',
                    'retry_after' => $timeWindow
                ]);
                exit;
            } else {
                http_response_code(429);
                header('Retry-After: ' . $timeWindow);
                die('Trop de requêtes. Veuillez réessayer plus tard.');
            }
        }
    }
    
    /**
     * Rate limiting pour l'authentification
     */
    public static function forAuth($identifier) {
        self::apply($identifier, 5, 900); // 5 tentatives en 15 minutes
    }
    
    /**
     * Rate limiting pour l'API
     */
    public static function forAPI($identifier) {
        self::apply($identifier, 1000, 3600); // 1000 requêtes par heure
    }
    
    /**
     * Rate limiting pour les formulaires
     */
    public static function forForms($identifier) {
        self::apply($identifier, 10, 300); // 10 soumissions en 5 minutes
    }
    
    /**
     * Vérifier si la requête est AJAX
     */
    private static function isAjaxRequest() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Journaliser les événements de sécurité
     */
    private static function logSecurityEvent($event, $userId = null, $level = 'INFO') {
        $logEntry = sprintf(
            "[%s] %s - IP: %s - User: %s - Event: %s" . PHP_EOL,
            date('Y-m-d H:i:s'),
            $level,
            self::getClientIp(),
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
     * Obtenir l'IP du client
     */
    private static function getClientIp() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        }
    }
}
?>