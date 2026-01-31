<?php
require_once __DIR__ . '/../utils/CSRFProtection.php';

class CSRFMiddleware {
    
    /**
     * Vérifier le token CSRF pour les requêtes non-GET
     */
    public static function verifyCSRF() {
        // Ne pas vérifier les requêtes GET, HEAD, OPTIONS
        if (in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD', 'OPTIONS'])) {
            return true;
        }
        
        $token = self::getTokenFromRequest();
        
        if (!CSRFProtection::validateToken($token)) {
            self::logSecurityEvent('Token CSRF invalide', null, 'WARNING');
            
            if (self::isAjaxRequest()) {
                http_response_code(419);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Token de sécurité invalide']);
                exit;
            } else {
                // Régénérer le token et rediriger avec erreur
                CSRFProtection::generateToken();
                header('Location: ' . $_SERVER['REQUEST_URI'] . '?csrf_error=1');
                exit;
            }
        }
        
        // Régénérer le token après utilisation (double submit cookie)
        CSRFProtection::generateToken();
        return true;
    }
    
    /**
     * Obtenir le token depuis la requête
     */
    private static function getTokenFromRequest() {
        // Priorité : en-tête HTTP, puis POST, puis GET
        if (!empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            return $_SERVER['HTTP_X_CSRF_TOKEN'];
        } elseif (!empty($_POST['csrf_token'])) {
            return $_POST['csrf_token'];
        } elseif (!empty($_GET['csrf_token'])) {
            return $_GET['csrf_token'];
        }
        
        return null;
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