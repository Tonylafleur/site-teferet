<?php
// Simple test runner to invoke the public router in CLI with simulated SERVER vars
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';

require_once __DIR__ . '/../public/index.php';

echo "Script finished\n";
