<?php
require_once __DIR__ . '/../config/SecureSession.php';

class AuthMiddleware {
    
    /**
     * Vérifier si l'utilisateur est authentifié
     */
    public static function requireAuth() {
        if (!SecureSession::isAuthenticated()) {
            // Journalisation de la tentative d'accès non autorisé
            self::logSecurityEvent('Tentative d\'accès non authentifié', null, 'WARNING');
            
            if (self::isAjaxRequest()) {
                http_response_code(401);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Authentification requise']);
                exit;
            } else {
                // Stocker l'URL demandée pour redirection après connexion
                SecureSession::set('redirect_after_login', $_SERVER['REQUEST_URI']);
                header('Location: /login');
                exit;
            }
        }
        
        // Vérifier si la session a expiré (en vérifiant le timestamp de dernière activité)
        if (self::isSessionExpired()) {
            self::logSecurityEvent('Session expirée', SecureSession::get('user_id'), 'WARNING');
            SecureSession::destroy();
            
            if (self::isAjaxRequest()) {
                http_response_code(419); // Session expirée
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Session expirée']);
                exit;
            } else {
                header('Location: /login?expired=1');
                exit;
            }
        }
        
        // Mettre à jour le timestamp de dernière activité
        self::updateLastActivity();
    }
    
    /**
     * Vérifier si l'utilisateur est administrateur
     */
    public static function requireAdmin() {
        // Vérifier d'abord l'authentification
        self::requireAuth();
        
        // Ensuite vérifier les permissions admin
        if (!SecureSession::get('is_admin') && SecureSession::get('role') !== 'admin') {
            self::logSecurityEvent('Tentative d\'accès admin non autorisé', SecureSession::get('user_id'), 'WARNING');
            
            if (self::isAjaxRequest()) {
                http_response_code(403);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Accès non autorisé']);
                exit;
            } else {
                header('Location: /403');
                exit;
            }
        }
    }
    
    /**
     * Vérifier les permissions spécifiques
     */
    public static function requirePermission($permission) {
        self::requireAuth();
        
        $userPermissions = SecureSession::get('permissions') ?? [];
        
        if (!in_array($permission, $userPermissions)) {
            self::logSecurityEvent("Tentative d'accès sans permission: $permission", SecureSession::get('user_id'), 'WARNING');
            
            if (self::isAjaxRequest()) {
                http_response_code(403);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Permissions insuffisantes']);
                exit;
            } else {
                header('Location: /403');
                exit;
            }
        }
    }
    
    /**
     * Vérifier si l'utilisateur peut accéder à une ressource
     */
    public static function canAccessResource($resourceOwnerId) {
        self::requireAuth();
        
        $currentUserId = SecureSession::get('user_id');
        $isAdmin = SecureSession::get('is_admin') || SecureSession::get('role') === 'admin';
        
        // Les admins peuvent tout accéder
        if ($isAdmin) {
            return true;
        }
        
        // Les utilisateurs ne peuvent accéder qu'à leurs propres ressources
        return $currentUserId == $resourceOwnerId;
    }
    
    /**
     * Vérifier si l'utilisateur a un rôle spécifique
     */
    public static function requireRole($role) {
        self::requireAuth();
        
        $userRole = SecureSession::get('role');
        
        if ($userRole !== $role) {
            self::logSecurityEvent("Tentative d'accès sans le rôle: $role", SecureSession::get('user_id'), 'WARNING');
            
            if (self::isAjaxRequest()) {
                http_response_code(403);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Rôle insuffisant']);
                exit;
            } else {
                header('Location: /403');
                exit;
            }
        }
    }
    
    /**
     * Vérifier si la session a expiré
     */
    private static function isSessionExpired() {
        $lastActivity = SecureSession::get('last_activity');
        $sessionTimeout = 3600; // 1 heure en secondes
        
        if ($lastActivity && (time() - $lastActivity > $sessionTimeout)) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Mettre à jour le timestamp de dernière activité
     */
    private static function updateLastActivity() {
        SecureSession::set('last_activity', time());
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
            // Prendre la première IP de la liste
            $ipList = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($ipList[0]);
        } elseif (!empty($_SERVER['HTTP_X_REAL_IP'])) {
            return $_SERVER['HTTP_X_REAL_IP'];
        } else {
            return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        }
    }
    
    /**
     * Rediriger l'utilisateur vers la page précédente après connexion
     */
    public static function getRedirectUrl() {
        return SecureSession::get('redirect_after_login') ?? '/';
    }
    
    /**
     * Effacer l'URL de redirection
     */
    public static function clearRedirectUrl() {
        SecureSession::delete('redirect_after_login');
    }
    
    /**
     * Vérifier si l'utilisateur est connecté (sans redirection)
     */
    public static function isLoggedIn() {
        return SecureSession::isAuthenticated() && !self::isSessionExpired();
    }
    
    /**
     * Obtenir l'ID de l'utilisateur connecté
     */
    public static function getCurrentUserId() {
        return SecureSession::get('user_id');
    }
    
    /**
     * Obtenir le rôle de l'utilisateur connecté
     */
    public static function getCurrentUserRole() {
        return SecureSession::get('role');
    }
    
    /**
     * Vérifier si l'utilisateur actuel est admin
     */
    public static function isAdmin() {
        return SecureSession::get('is_admin') || SecureSession::get('role') === 'admin';
    }
}
?>