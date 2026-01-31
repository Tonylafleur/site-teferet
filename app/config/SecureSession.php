<?php
class SecureSession {
    
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            
            // Détection automatique du HTTPS
            $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';

            // Configuration sécurisée des sessions
            ini_set('session.cookie_httponly', 1);
            
            // CORRECTION ICI : On active 'cookie_secure' seulement si on est en HTTPS
            ini_set('session.cookie_secure', $isHttps ? 1 : 0);
            
            ini_set('session.use_strict_mode', 1);
            ini_set('session.cookie_samesite', 'Lax'); // 'Lax' est préférable à 'Strict' pour les redirections entre sites
            ini_set('session.cookie_lifetime', 0);
            
            session_start();
            
            // Régénérer l'ID périodiquement
            if (!isset($_SESSION['last_regeneration'])) {
                self::regenerate();
            } elseif (time() - $_SESSION['last_regeneration'] > 1800) {
                self::regenerate();
            }
        }
    }
    
    /**
     * Régénérer l'ID de session
     */
    public static function regenerate() {
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
    
    /**
     * Vérifier si l'utilisateur est authentifié
     */
    public static function isAuthenticated() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Définir une variable de session
     */
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    /**
     * Obtenir une variable de session
     */
    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }
    
    /**
     * Supprimer une variable de session
     */
    public static function delete($key) {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    /**
     * Détruire la session
     */
    public static function destroy() {
        // Effacer toutes les variables de session
        $_SESSION = [];
        
        // Supprimer le cookie de session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Détruire la session
        session_destroy();
    }
    
    /**
     * Définir les données d'authentification utilisateur
     */
    public static function setUser($userId, $userData = []) {
        $_SESSION['user_id'] = $userId;
        $_SESSION['authenticated'] = true;
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();
        
        // Stocker les données utilisateur supplémentaires
        foreach ($userData as $key => $value) {
            $_SESSION[$key] = $value;
        }
        
        // Régénérer l'ID de session après la connexion
        self::regenerate();
    }
    
    /**
     * Déconnecter l'utilisateur
     */
    public static function logout() {
        self::destroy();
    }
    
    /**
     * Vérifier si un flash message existe
     */
    public static function hasFlash($key) {
        $flashKey = 'flash_' . $key;
        return isset($_SESSION[$flashKey]);
    }
    
    /**
     * Obtenir un flash message
     */
    public static function getFlash($key) {
        $flashKey = 'flash_' . $key;
        $message = $_SESSION[$flashKey] ?? null;
        
        if (isset($_SESSION[$flashKey])) {
            unset($_SESSION[$flashKey]);
        }
        
        return $message;
    }
    
    /**
     * Définir un flash message
     */
    public static function setFlash($key, $message) {
        $flashKey = 'flash_' . $key;
        $_SESSION[$flashKey] = $message;
    }
    
    /**
     * Obtenir toutes les données de session (pour débogage)
     */
    public static function getAll() {
        return $_SESSION;
    }
    
    /**
     * Nettoyer les anciennes données de session
     */
    public static function cleanup() {
        $timeout = 3600; // 1 heure
        $now = time();
        
        foreach ($_SESSION as $key => $value) {
            // Supprimer les données temporaires anciennes
            if (strpos($key, 'temp_') === 0 && isset($value['timestamp'])) {
                if ($now - $value['timestamp'] > $timeout) {
                    unset($_SESSION[$key]);
                }
            }
        }
    }
}
?>