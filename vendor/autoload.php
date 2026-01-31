<?php
/**
 * Teferet Cosmétiques - Composer Autoloader
 * 
 * This is a minimal autoloader for the Teferet project.
 * Note: Full dependency installation requires composer install with internet access.
 */

// PSR-4 Autoloader for Teferet namespace
spl_autoload_register(function ($class) {
    // Define namespace prefix
    $prefix = 'Teferet\\';
    $baseDir = __DIR__ . '/../';
    
    // Check if the class uses the Teferet namespace
    if (strpos($class, $prefix) === 0) {
        // Remove the prefix and convert to file path
        $relativeClass = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        
        // Check if file exists and include it
        if (file_exists($file)) {
            require $file;
            return true;
        }
    }
    
    return false;
});

// Fallback autoloader for legacy non-namespaced classes (models/controllers)
spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/../';

    // If class name ends with Controller, look in app/controllers
    if (preg_match('/Controller$/', $class)) {
        $file = $baseDir . 'app/controllers/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }

    // Try models folder
    $fileModel = $baseDir . 'app/models/' . $class . '.php';
    if (file_exists($fileModel)) {
        require_once $fileModel;
        return true;
    }

    // Try utils and middleware locations as a last resort
    $fileUtil = $baseDir . 'app/utils/' . $class . '.php';
    if (file_exists($fileUtil)) {
        require_once $fileUtil;
        return true;
    }

    $fileMiddleware = $baseDir . 'app/middleware/' . $class . '.php';
    if (file_exists($fileMiddleware)) {
        require_once $fileMiddleware;
        return true;
    }

    return false;
});

// Load version and installed packages info
$packages = array(
    'monolog/monolog' => 'Monolog\\Logger',
    'vlucas/phpdotenv' => 'Dotenv\\Dotenv',
    'ramsey/uuid' => 'Ramsey\\Uuid\\Uuid',
    'intervention/image' => 'Intervention\\Image\\ImageManagerStatic',
    'nesbot/carbon' => 'Carbon\\Carbon',
    'phpunit/phpunit' => 'PHPUnit\\Framework\\TestCase',
);

// Return composer autoloader interface
return array(
    'version' => '1.0.0',
    'packages' => $packages,
);
