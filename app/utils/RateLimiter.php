<?php

class RateLimiter {
    private $storageDir;
    
    public function __construct($storageDir = null) {
        $this->storageDir = $storageDir ?: __DIR__ . '/../storage/ratelimits/';
        
        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0755, true);
        }
    }
    
    public function check($identifier, $maxRequests, $timeWindow = 3600) {
        $filename = $this->getFilename($identifier);
        $now = time();
        
        if (file_exists($filename)) {
            $data = json_decode(file_get_contents($filename), true);
            
            // Nettoyer les anciennes entrées
            $data = array_filter($data, function($timestamp) use ($now, $timeWindow) {
                return ($now - $timestamp) < $timeWindow;
            });
            
            // Vérifier la limite
            if (count($data) >= $maxRequests) {
                return false;
            }
        } else {
            $data = [];
        }
        
        // Ajouter la nouvelle requête
        $data[] = $now;
        file_put_contents($filename, json_encode($data));
        
        return true;
    }
    
    public function checkLoginAttempts($username) {
        $key = 'login_attempts_' . md5(strtolower($username));
        return $this->check($key, SecurityConfig::RATE_LIMIT_LOGIN_ATTEMPTS, 3600);
    }
    
    public function getRemainingAttempts($identifier) {
        $filename = $this->getFilename($identifier);
        
        if (!file_exists($filename)) {
            return SecurityConfig::RATE_LIMIT_LOGIN_ATTEMPTS;
        }
        
        $data = json_decode(file_get_contents($filename), true);
        $remaining = SecurityConfig::RATE_LIMIT_LOGIN_ATTEMPTS - count($data);
        
        return max(0, $remaining);
    }
    
    private function getFilename($identifier) {
        $safeIdentifier = preg_replace('/[^a-zA-Z0-9_-]/', '', $identifier);
        return $this->storageDir . md5($safeIdentifier) . '.json';
    }
}