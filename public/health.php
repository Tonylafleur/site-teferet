<?php
// Simple healthcheck to verify Apache->PHP execution and error logging
error_log('[HEALTHCHECK] public/health.php executed');
http_response_code(200);
echo "OK";
