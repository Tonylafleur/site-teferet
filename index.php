<?php
// Front controller shim for Apache when site is accessed at /teferet-cosmetiques/
// This file simply delegates to the real public front controller.

$publicIndex = __DIR__ . '/public/index.php';
if (file_exists($publicIndex)) {
    require $publicIndex;
    exit;
}

// Fallback: simple error if public/index.php missing
http_response_code(500);
echo "<h1>500 - Front controller not found</h1>";
echo "<p>Missing <code>public/index.php</code> - make sure your repo structure is intact.</p>";
exit;
