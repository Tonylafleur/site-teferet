<?php

// Chargement de l'autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// Chargement des variables d'environnement
if (file_exists(__DIR__ . '/../.env')) {
    $env = parse_ini_file(__DIR__ . '/../.env');
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
        putenv("$key=$value");
    }
}

// Initialisation de la sécurité
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/SecureSession.php';
require_once __DIR__ . '/../utils/CSRFProtection.php';
require_once __DIR__ . '/../utils/InputValidator.php';
require_once __DIR__ . '/../utils/SQLInjectionProtection.php';
require_once __DIR__ . '/../utils/SecureUpload.php';
require_once __DIR__ . '/../utils/RateLimiter.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

// Démarrer la configuration de sécurité
SecurityConfig::init();

// Journalisation des événements de sécurité
function logSecurityEvent($event, $user = null, $level = 'INFO') {
    $logEntry = sprintf(
        "[%s] %s - IP: %s - User: %s - Event: %s" . PHP_EOL,
        date('Y-m-d H:i:s'),
        $level,
        $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
        $user ?? 'GUEST',
        $event
    );
    
    file_put_contents(__DIR__ . '/../logs/security.log', $logEntry, FILE_APPEND);
}