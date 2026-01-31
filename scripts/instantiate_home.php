<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';

try {
    $controller = new HomeController();
    echo "HomeController instantiated\n";
    echo "method index exists: " . (method_exists($controller, 'index') ? 'yes' : 'no') . "\n";
} catch (Throwable $e) {
    echo "Throwable: " . $e->getMessage() . " in " . $e->getFile() . ':' . $e->getLine() . "\n";
}
