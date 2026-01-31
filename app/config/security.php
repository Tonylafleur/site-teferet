<?php

class SecurityConfig {
    // Configuration CSRF
    const CSRF_TOKEN_NAME = 'csrf_token';
    const CSRF_TOKEN_LIFETIME = 3600; // 1 heure
    
    // Configuration des sessions
    const SESSION_TIMEOUT = 1800; // 30 minutes
    const SESSION_REGENERATE_INTERVAL = 300; // 5 minutes
    
    // Configuration upload
    const UPLOAD_MAX_SIZE = 2097152; // 2MB
    const ALLOWED_MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'application/pdf' => 'pdf'
    ];
    
    // Configuration mots de passe
    const PASSWORD_MIN_LENGTH = 8;
    const PASSWORD_REQUIRE_UPPERCASE = true;
    const PASSWORD_REQUIRE_LOWERCASE = true;
    const PASSWORD_REQUIRE_NUMBERS = true;
    const PASSWORD_REQUIRE_SPECIAL_CHARS = true;
    
    // Configuration taux limite
    const RATE_LIMIT_REQUESTS = 100; // Requêtes par heure
    const RATE_LIMIT_LOGIN_ATTEMPTS = 5; // Tentatives de connexion
    
    public static function init() {
        // Headers de sécurité
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Configuration PHP
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1);
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_samesite', 'Strict');
        
        if (self::isProduction()) {
            ini_set('display_errors', 0);
            ini_set('log_errors', 1);
        }
    }
    
    public static function isProduction() {
        return ($_ENV['APP_ENV'] ?? 'development') === 'production';
    }
}