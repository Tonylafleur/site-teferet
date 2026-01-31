<?php
// Configuration de l'application Teferet Cosmétiques

return [
    'app' => [
        'name' => $_ENV['APP_NAME'] ?? 'Teferet Cosmétiques',
        'env' => $_ENV['APP_ENV'] ?? 'development',
        'url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
        'debug' => filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN),
        'timezone' => 'Europe/Paris'
    ],
    
    'database' => [
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'port' => $_ENV['DB_PORT'] ?? '3306',
        'database' => $_ENV['DB_NAME'] ?? 'teferet_cosmetiques',
        'username' => $_ENV['DB_USER'] ?? 'admin321',
        'password' => $_ENV['DB_PASS'] ?? 'admin321',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci'
    ],
    
    'session' => [
        'name' => $_ENV['SESSION_NAME'] ?? 'teferet_cosmetiques',
        'lifetime' => (int) ($_ENV['SESSION_LIFETIME'] ?? 7200),
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true
    ],
    
    'uploads' => [
        'path' => $_ENV['UPLOAD_PATH'] ?? __DIR__ . '/../../public/uploads/',
        'max_size' => (int) ($_ENV['UPLOAD_MAX_SIZE'] ?? 5 * 1024 * 1024),
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'],
        'allowed_mimes' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf']
    ],
    
    'mail' => [
        'host' => $_ENV['MAIL_HOST'] ?? 'localhost',
        'port' => (int) ($_ENV['MAIL_PORT'] ?? 1025),
        'username' => $_ENV['MAIL_USERNAME'] ?? null,
        'password' => $_ENV['MAIL_PASSWORD'] ?? null,
        'from' => $_ENV['MAIL_FROM'] ?? 'contact@teferet.com'
    ]
];