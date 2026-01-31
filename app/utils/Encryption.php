<?php

class Encryption {
    private $key;
    private $cipher = 'aes-256-gcm';
    private $tagLength = 16;
    
    public function __construct() {
        // Récupérer la clé depuis l'environnement
        $this->key = $_ENV['ENCRYPTION_KEY'] ?? 'default_key_change_in_production_2024';
        
        if (strlen($this->key) < 32) {
            throw new Exception('Encryption key must be at least 32 characters long');
        }
        
        // Vérifier que le cipher est disponible
        if (!in_array($this->cipher, openssl_get_cipher_methods())) {
            $this->cipher = 'aes-256-cbc'; // Fallback
        }
    }
    
    /**
     * Chiffre une donnée
     */
    public function encrypt($data) {
        if (empty($data)) {
            return $data;
        }
        
        // Convertir les tableaux/objets en JSON
        if (is_array($data) || is_object($data)) {
            $data = json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
        }
        
        // Générer un IV sécurisé
        $ivLength = openssl_cipher_iv_length($this->cipher);
        $iv = openssl_random_pseudo_bytes($ivLength);
        
        // Chiffrer les données
        if ($this->cipher === 'aes-256-gcm') {
            $tag = '';
            $encrypted = openssl_encrypt(
                $data, 
                $this->cipher, 
                $this->key, 
                OPENSSL_RAW_DATA, 
                $iv, 
                $tag,
                '',
                $this->tagLength
            );
            
            if ($encrypted === false) {
                throw new Exception('Encryption failed: ' . openssl_error_string());
            }
            
            // Combiner IV + tag + données chiffrées
            $result = base64_encode($iv . $tag . $encrypted);
        } else {
            // Mode CBC
            $encrypted = openssl_encrypt(
                $data, 
                $this->cipher, 
                $this->key, 
                OPENSSL_RAW_DATA, 
                $iv
            );
            
            if ($encrypted === false) {
                throw new Exception('Encryption failed: ' . openssl_error_string());
            }
            
            // Combiner IV + données chiffrées
            $result = base64_encode($iv . $encrypted);
        }
        
        return $result;
    }
    
    /**
     * Déchiffre une donnée
     */
    public function decrypt($encryptedData) {
        if (empty($encryptedData)) {
            return $encryptedData;
        }
        
        $data = base64_decode($encryptedData);
        if ($data === false) {
            throw new Exception('Invalid encrypted data format');
        }
        
        $ivLength = openssl_cipher_iv_length($this->cipher);
        
        if ($this->cipher === 'aes-256-gcm') {
            if (strlen($data) < $ivLength + $this->tagLength) {
                throw new Exception('Encrypted data too short');
            }
            
            $iv = substr($data, 0, $ivLength);
            $tag = substr($data, $ivLength, $this->tagLength);
            $encrypted = substr($data, $ivLength + $this->tagLength);
            
            $decrypted = openssl_decrypt(
                $encrypted, 
                $this->cipher, 
                $this->key, 
                OPENSSL_RAW_DATA, 
                $iv, 
                $tag
            );
        } else {
            // Mode CBC
            if (strlen($data) < $ivLength) {
                throw new Exception('Encrypted data too short');
            }
            
            $iv = substr($data, 0, $ivLength);
            $encrypted = substr($data, $ivLength);
            
            $decrypted = openssl_decrypt(
                $encrypted, 
                $this->cipher, 
                $this->key, 
                OPENSSL_RAW_DATA, 
                $iv
            );
        }
        
        if ($decrypted === false) {
            throw new Exception('Decryption failed: ' . openssl_error_string());
        }
        
        // Essayer de décoder le JSON, sinon retourner la chaîne
        $jsonData = json_decode($decrypted, true);
        return (json_last_error() === JSON_ERROR_NONE) ? $jsonData : $decrypted;
    }
    
    /**
     * Hash un mot de passe
     */
    public function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
    }
    
    /**
     * Vérifie un mot de passe
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Génère un token sécurisé
     */
    public function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Génère une clé d'encryption sécurisée
     */
    public static function generateKey($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Chiffre un fichier
     */
    public function encryptFile($sourcePath, $destPath = null) {
        if (!file_exists($sourcePath)) {
            throw new Exception('Source file does not exist');
        }
        
        $destPath = $destPath ?: $sourcePath . '.enc';
        
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->cipher));
        $source = fopen($sourcePath, 'rb');
        $dest = fopen($destPath, 'wb');
        
        if (!$source || !$dest) {
            throw new Exception('Cannot open files for encryption');
        }
        
        // Écrire l'IV
        fwrite($dest, $iv);
        
        // Chiffrer le fichier par blocs
        while (!feof($source)) {
            $chunk = fread($source, 8192);
            if ($chunk === false) {
                break;
            }
            
            $encryptedChunk = openssl_encrypt($chunk, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv);
            
            // Pour GCM, on aurait besoin de gérer le tag différemment
            if ($this->cipher === 'aes-256-gcm') {
                throw new Exception('GCM mode not supported for file encryption in this implementation');
            }
            
            fwrite($dest, $encryptedChunk);
        }
        
        fclose($source);
        fclose($dest);
        
        return $destPath;
    }
    
    /**
     * Vérifie si une chaîne est chiffrée
     */
    public function isEncrypted($data) {
        if (empty($data) || !is_string($data)) {
            return false;
        }
        
        // Vérifier le format base64
        if (base64_decode($data, true) === false) {
            return false;
        }
        
        $decoded = base64_decode($data);
        $ivLength = openssl_cipher_iv_length($this->cipher);
        
        return strlen($decoded) > $ivLength;
    }
}
?>