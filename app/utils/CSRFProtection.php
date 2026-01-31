<?php
require_once __DIR__ . '/../config/SecureSession.php';

class CSRFProtection {
    private static $initialized = false;
    private static $secret;
    private static $config;
    
    /**
     * Initialisation sécurisée
     */
    private static function initialize() {
        if (self::$initialized) {
            return;
        }
        
        // Configuration par défaut
        self::$config = [
            'token_name' => 'csrf_token',
            'token_lifetime' => 3600, // 1 heure
            'max_tokens_per_session' => 10,
            'hmac_algo' => 'sha256'
        ];
        
        // Charger la clé secrète depuis l'environnement
        self::$secret = self::loadSecretKey();
        
        // Nettoyer les tokens expirés
        self::cleanupExpiredTokens();
        
        self::$initialized = true;
    }
    
    /**
     * Charger la clé secrète de manière sécurisée
     */
    private static function loadSecretKey() {
        $secret = $_ENV['CSRF_SECRET'] ?? 'csrf_Tf7!9xK#pL2$qW8zM5vR&tY4@cE1*bN3';
        
        if (empty($secret) || $secret === 'csrf_Tf7!9xK#pL2$qW8zM5vR&tY4@cE1*bN3') {
            error_log('CSRF Warning: Using default CSRF secret key. Change CSRF_SECRET in .env for production.');
        }
        
        return $secret;
    }
    
    /**
     * Générer un token CSRF sécurisé
     */
    public static function generateToken($identifier = 'default') {
        self::initialize();
        
        // Vérifier la limite de tokens par session
        self::enforceTokenLimit();
        
        // Générer les composants du token
        $random = random_bytes(32);
        $timestamp = time();
        $sessionId = session_id();
        
        // Créer le payload
        $payload = [
            'id' => $identifier,
            'ts' => $timestamp,
            'rand' => bin2hex($random),
            'sess' => substr(hash('sha256', $sessionId), 0, 16)
        ];
        
        // Encoder le payload
        $payloadEncoded = base64_encode(json_encode($payload));
        
        // Générer la signature HMAC
        $signature = hash_hmac(self::$config['hmac_algo'], $payloadEncoded, self::$secret);
        
        // Token final : payload.signature
        $token = $payloadEncoded . '.' . $signature;
        
        // Stocker le token dans la session
        self::storeToken($identifier, $token, $timestamp);
        
        return $token;
    }
    
    /**
     * Valider un token CSRF
     */
    public static function validateToken($token, $identifier = 'default') {
        self::initialize();
        
        if (empty($token)) {
            return false;
        }
        
        // Séparer le payload et la signature
        $parts = explode('.', $token);
        if (count($parts) !== 2) {
            return false;
        }
        
        list($payloadEncoded, $signature) = $parts;
        
        // Vérifier la signature HMAC
        $expectedSignature = hash_hmac(self::$config['hmac_algo'], $payloadEncoded, self::$secret);
        if (!hash_equals($expectedSignature, $signature)) {
            return false;
        }
        
        // Décoder le payload
        $payload = json_decode(base64_decode($payloadEncoded), true);
        if (!$payload || !isset($payload['id'], $payload['ts'], $payload['rand'], $payload['sess'])) {
            return false;
        }
        
        // Vérifier l'identifiant
        if ($payload['id'] !== $identifier) {
            return false;
        }
        
        // Vérifier la durée de vie
        if (time() - $payload['ts'] > self::$config['token_lifetime']) {
            return false;
        }
        
        // Vérifier la session
        $sessionHash = substr(hash('sha256', session_id()), 0, 16);
        if (!hash_equals($payload['sess'], $sessionHash)) {
            return false;
        }
        
        // Vérifier que le token existe dans la session
        if (!self::isTokenStored($identifier, $token)) {
            return false;
        }
        
        // Token valide - le supprimer pour usage unique
        self::removeToken($identifier, $token);
        
        return true;
    }
    
    /**
     * Stocker un token dans la session
     */
    private static function storeToken($identifier, $token, $timestamp) {
        $tokens = SecureSession::get('csrf_tokens', []);
        
        $tokens[$identifier][] = [
            'token' => $token,
            'created_at' => $timestamp,
            'used' => false
        ];
        
        SecureSession::set('csrf_tokens', $tokens);
    }
    
    /**
     * Vérifier si un token est stocké
     */
    private static function isTokenStored($identifier, $token) {
        $tokens = SecureSession::get('csrf_tokens', []);
        
        if (!isset($tokens[$identifier])) {
            return false;
        }
        
        foreach ($tokens[$identifier] as $storedToken) {
            if (hash_equals($storedToken['token'], $token) && !$storedToken['used']) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Marquer un token comme utilisé
     */
    private static function removeToken($identifier, $token) {
        $tokens = SecureSession::get('csrf_tokens', []);
        
        if (!isset($tokens[$identifier])) {
            return;
        }
        
        foreach ($tokens[$identifier] as $key => $storedToken) {
            if (hash_equals($storedToken['token'], $token)) {
                unset($tokens[$identifier][$key]);
                break;
            }
        }
        
        // Réindexer le tableau
        if (empty($tokens[$identifier])) {
            unset($tokens[$identifier]);
        } else {
            $tokens[$identifier] = array_values($tokens[$identifier]);
        }
        
        SecureSession::set('csrf_tokens', $tokens);
    }
    
    /**
     * Appliquer la limite de tokens par session
     */
    private static function enforceTokenLimit() {
        $tokens = SecureSession::get('csrf_tokens', []);
        $totalTokens = 0;
        
        foreach ($tokens as $identifierTokens) {
            $totalTokens += count($identifierTokens);
        }
        
        if ($totalTokens >= self::$config['max_tokens_per_session']) {
            // Supprimer les tokens les plus anciens
            self::cleanupOldTokens();
        }
    }
    
    /**
     * Nettoyer les tokens expirés
     */
    private static function cleanupExpiredTokens() {
        $tokens = SecureSession::get('csrf_tokens', []);
        $now = time();
        
        foreach ($tokens as $identifier => &$identifierTokens) {
            $identifierTokens = array_filter($identifierTokens, function($token) use ($now) {
                return ($now - $token['created_at']) <= self::$config['token_lifetime'];
            });
            
            if (empty($identifierTokens)) {
                unset($tokens[$identifier]);
            }
        }
        
        SecureSession::set('csrf_tokens', $tokens);
    }
    
    /**
     * Nettoyer les anciens tokens
     */
    private static function cleanupOldTokens() {
        $tokens = SecureSession::get('csrf_tokens', []);
        $allTokens = [];
        
        // Rassembler tous les tokens
        foreach ($tokens as $identifier => $identifierTokens) {
            foreach ($identifierTokens as $token) {
                $allTokens[] = [
                    'identifier' => $identifier,
                    'token' => $token['token'],
                    'created_at' => $token['created_at']
                ];
            }
        }
        
        // Trier par date de création (plus anciens en premier)
        usort($allTokens, function($a, $b) {
            return $a['created_at'] - $b['created_at'];
        });
        
        // Garder seulement les tokens les plus récents
        $tokensToKeep = array_slice($allTokens, -self::$config['max_tokens_per_session']);
        
        // Reconstruire la structure des tokens
        $newTokens = [];
        foreach ($tokensToKeep as $token) {
            $newTokens[$token['identifier']][] = [
                'token' => $token['token'],
                'created_at' => $token['created_at'],
                'used' => false
            ];
        }
        
        SecureSession::set('csrf_tokens', $newTokens);
    }
    
    /**
     * Générer un champ de formulaire CSRF
     */
    public static function getTokenField($identifier = 'default') {
        $token = self::generateToken($identifier);
        return '<input type="hidden" name="' . self::$config['token_name'] . '" value="' . htmlspecialchars($token, ENT_QUOTES) . '">';
    }
    
    /**
     * Générer un token pour les en-têtes HTTP (API)
     */
    public static function getTokenForHeader($identifier = 'api') {
        return self::generateToken($identifier);
    }
    
    /**
     * Valider un token depuis les en-têtes HTTP
     */
    public static function validateHeaderToken($identifier = 'api') {
        $token = self::getTokenFromHeader();
        return self::validateToken($token, $identifier);
    }
    
    /**
     * Récupérer le token depuis les en-têtes HTTP
     */
    private static function getTokenFromHeader() {
        $headers = [
            'HTTP_X_CSRF_TOKEN',
            'HTTP_X_XSRF_TOKEN',
            'HTTP_X_CSRFTOKEN'
        ];
        
        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                return $_SERVER[$header];
            }
        }
        
        return null;
    }
    
    /**
     * Vérifier la validité d'un token sans le consommer
     */
    public static function verifyToken($token, $identifier = 'default') {
        self::initialize();
        
        if (empty($token)) {
            return false;
        }
        
        $parts = explode('.', $token);
        if (count($parts) !== 2) {
            return false;
        }
        
        list($payloadEncoded, $signature) = $parts;
        
        // Vérifier la signature
        $expectedSignature = hash_hmac(self::$config['hmac_algo'], $payloadEncoded, self::$secret);
        if (!hash_equals($expectedSignature, $signature)) {
            return false;
        }
        
        // Vérifier le payload
        $payload = json_decode(base64_decode($payloadEncoded), true);
        if (!$payload || !isset($payload['id'], $payload['ts'])) {
            return false;
        }
        
        // Vérifier l'identifiant et la durée de vie
        return $payload['id'] === $identifier && 
               (time() - $payload['ts'] <= self::$config['token_lifetime']);
    }
    
    /**
     * Vider tous les tokens (pour la déconnexion)
     */
    public static function clearAllTokens() {
        SecureSession::set('csrf_tokens', []);
    }
}