<?php
class MaintenanceMiddleware {
    
    /**
     * Vérifier si le site est en maintenance
     */
    public static function checkMaintenance() {
        $maintenanceFile = __DIR__ . '/../config/maintenance.php';
        
        if (file_exists($maintenanceFile)) {
            $maintenanceConfig = require $maintenanceFile;
            
            if ($maintenanceConfig['enabled'] ?? false) {
                // Autoriser les IPs spécifiques
                $allowedIPs = $maintenanceConfig['allowed_ips'] ?? [];
                $clientIP = self::getClientIp();
                
                if (!in_array($clientIP, $allowedIPs)) {
                    self::showMaintenancePage($maintenanceConfig);
                }
            }
        }
    }
    
    /**
     * Afficher la page de maintenance
     */
    private static function showMaintenancePage($config) {
        http_response_code(503);
        header('Retry-After: 3600'); // 1 heure
        
        if (self::isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode([
                'error' => 'Service en maintenance',
                'message' => $config['message'] ?? 'Le site est actuellement en maintenance.'
            ]);
            exit;
        }
        
        $maintenanceView = __DIR__ . '/../app/views/maintenance.php';
        if (file_exists($maintenanceView)) {
            require $maintenanceView;
        } else {
            // Vue par défaut
            echo '<!DOCTYPE html>
            <html>
            <head>
                <title>Maintenance</title>
                <style>
                    body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
                    h1 { color: #333; }
                    p { color: #666; }
                </style>
            </head>
            <body>
                <h1>Site en maintenance</h1>
                <p>' . ($config['message'] ?? 'Nous serons de retour bientôt.') . '</p>
            </body>
            </html>';
        }
        exit;
    }
    
    /**
     * Vérifier si la requête est AJAX
     */
    private static function isAjaxRequest() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Obtenir l'IP du client
     */
    private static function getClientIp() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        }
    }
}
?>