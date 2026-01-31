<?php

class Validator {
    
    /**
     * Valide un email
     */
    public static function email($email) {
        if (empty($email)) {
            return false;
        }
        
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);
        if ($email === false) {
            return false;
        }
        
        // Vérification DNS supplémentaire
        $domain = explode('@', $email)[1] ?? '';
        if (!checkdnsrr($domain, 'MX') && !checkdnsrr($domain, 'A')) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Valide un mot de passe
     */
    public static function password($password, $minLength = 8, $requireSpecial = true) {
        if (empty($password) || strlen($password) < $minLength) {
            return false;
        }
        
        $checks = [
            'length' => strlen($password) >= $minLength,
            'uppercase' => preg_match('/[A-Z]/', $password),
            'lowercase' => preg_match('/[a-z]/', $password),
            'number' => preg_match('/[0-9]/', $password),
        ];
        
        if ($requireSpecial) {
            $checks['special'] = preg_match('/[!@#$%^&*()\-_=+{};:,<.>]/', $password);
        }
        
        // Require au moins 3 des 4 (ou 4 des 5) critères
        $passed = array_sum($checks);
        $required = $requireSpecial ? 4 : 3;
        
        return $passed >= $required;
    }
    
    /**
     * Valide une URL
     */
    public static function url($url) {
        if (empty($url)) {
            return false;
        }
        
        $url = filter_var($url, FILTER_VALIDATE_URL);
        if ($url === false) {
            return false;
        }
        
        // Vérifier les protocoles autorisés
        $allowedSchemes = ['http', 'https', 'ftp'];
        $scheme = parse_url($url, PHP_URL_SCHEME);
        
        return in_array(strtolower($scheme), $allowedSchemes);
    }
    
    /**
     * Valide un numéro de téléphone (format international basique)
     */
    public static function phone($phone) {
        if (empty($phone)) {
            return false;
        }
        
        // Format international basique
        $pattern = '/^[\+]?[0-9\s\-\/\(\)\.]{8,20}$/';
        return preg_match($pattern, $phone) === 1;
    }
    
    /**
     * Valide un code postal (format international basique)
     */
    public static function postalCode($postalCode, $country = 'FR') {
        if (empty($postalCode)) {
            return false;
        }
        
        $patterns = [
            'FR' => '/^\d{5}$/', // France
            'US' => '/^\d{5}(-\d{4})?$/', // USA
            'CA' => '/^[A-Za-z]\d[A-Za-z] \d[A-Za-z]\d$/', // Canada
            'UK' => '/^[A-Z]{1,2}\d[A-Z\d]? \d[A-Z]{2}$/', // Royaume-Uni
            'DE' => '/^\d{5}$/', // Allemagne
            'default' => '/^[A-Z0-9\-\s]{3,10}$/' // Format international
        ];
        
        $pattern = $patterns[$country] ?? $patterns['default'];
        return preg_match($pattern, $postalCode) === 1;
    }
    
    /**
     * Valide une date
     */
    public static function date($date, $format = 'Y-m-d') {
        if (empty($date)) {
            return false;
        }
        
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
    
    /**
     * Valide une date de naissance (au moins 13 ans)
     */
    public static function birthDate($date, $minAge = 13, $format = 'Y-m-d') {
        if (!self::date($date, $format)) {
            return false;
        }
        
        $birthDate = DateTime::createFromFormat($format, $date);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        
        return $age >= $minAge;
    }
    
    /**
     * Valide un prix
     */
    public static function price($price, $min = 0, $max = 1000000) {
        if (!is_numeric($price)) {
            return false;
        }
        
        $price = (float) $price;
        return $price >= $min && $price <= $max;
    }
    
    /**
     * Valide une quantité
     */
    public static function quantity($quantity, $min = 0, $max = 1000) {
        if (!is_numeric($quantity)) {
            return false;
        }
        
        $quantity = (int) $quantity;
        return $quantity >= $min && $quantity <= $max;
    }
    
    /**
     * Valide un nom (alphabétique avec accents)
     */
    public static function name($name, $minLength = 2, $maxLength = 50) {
        if (empty($name)) {
            return false;
        }
        
        $length = mb_strlen($name);
        if ($length < $minLength || $length > $maxLength) {
            return false;
        }
        
        // Autoriser les lettres, espaces, tirets et apostrophes
        return preg_match('/^[\p{L}\s\-\']+$/u', $name) === 1;
    }
    
    /**
     * Valide un nom d'entreprise
     */
    public static function companyName($name, $minLength = 2, $maxLength = 100) {
        if (empty($name)) {
            return false;
        }
        
        $length = mb_strlen($name);
        if ($length < $minLength || $length > $maxLength) {
            return false;
        }
        
        // Plus permissif que les noms personnels
        return preg_match('/^[\p{L}0-9\s\-\'\.&]+$/u', $name) === 1;
    }
    
    /**
     * Valide un nom d'utilisateur
     */
    public static function username($username, $minLength = 3, $maxLength = 30) {
        if (empty($username)) {
            return false;
        }
        
        $length = mb_strlen($username);
        if ($length < $minLength || $length > $maxLength) {
            return false;
        }
        
        // Lettres, chiffres, tirets, underscores
        return preg_match('/^[a-zA-Z0-9_-]+$/', $username) === 1;
    }
    
    /**
     * Valide un IBAN
     */
    public static function iban($iban) {
        if (empty($iban)) {
            return false;
        }
        
        // Nettoyer l'IBAN
        $iban = strtoupper(str_replace(' ', '', $iban));
        
        // Vérifier la longueur
        if (strlen($iban) < 15 || strlen($iban) > 34) {
            return false;
        }
        
        // Vérifier le format
        if (!preg_match('/^[A-Z]{2}\d{2}[A-Z0-9]{11,30}$/', $iban)) {
            return false;
        }
        
        // Algorithme de validation IBAN
        $rearranged = substr($iban, 4) . substr($iban, 0, 4);
        $converted = '';
        
        for ($i = 0; $i < strlen($rearranged); $i++) {
            $char = $rearranged[$i];
            if (ctype_alpha($char)) {
                $converted .= (ord($char) - 55);
            } else {
                $converted .= $char;
            }
        }
        
        // Vérification modulo 97
        return bcmod($converted, '97') === '1';
    }
    
    /**
     * Valide un numéro de carte de crédit (format basique)
     */
    public static function creditCard($number) {
        if (empty($number)) {
            return false;
        }
        
        // Nettoyer le numéro
        $number = preg_replace('/\D/', '', $number);
        
        // Vérifier la longueur
        if (strlen($number) < 13 || strlen($number) > 19) {
            return false;
        }
        
        // Algorithme de Luhn
        $sum = 0;
        $reverse = strrev($number);
        
        for ($i = 0; $i < strlen($reverse); $i++) {
            $digit = (int) $reverse[$i];
            
            if ($i % 2 === 1) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }
            
            $sum += $digit;
        }
        
        return $sum % 10 === 0;
    }
    
    /**
     * Valide un fichier uploadé
     */
    public static function uploadedFile($file, $allowedTypes = [], $maxSize = 2097152) {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }
        
        // Vérifier la taille
        if ($file['size'] > $maxSize) {
            return false;
        }
        
        // Vérifier le type MIME
        if (!empty($allowedTypes)) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            
            if (!in_array($mimeType, $allowedTypes)) {
                return false;
            }
        }
        
        // Vérifier l'extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $dangerousExtensions = ['php', 'phtml', 'php3', 'php4', 'php5', 'phar', 'html', 'htm', 'js'];
        
        if (in_array($extension, $dangerousExtensions)) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Valide une image
     */
    public static function image($file, $maxWidth = 5000, $maxHeight = 5000) {
        if (!self::uploadedFile($file, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
            return false;
        }
        
        // Vérifier les dimensions
        $imageInfo = getimagesize($file['tmp_name']);
        if (!$imageInfo) {
            return false;
        }
        
        list($width, $height) = $imageInfo;
        
        return $width <= $maxWidth && $height <= $maxHeight;
    }
    
    /**
     * Valide un CAPTCHA (exemple basique)
     */
    public static function captcha($input, $sessionKey = 'captcha') {
        if (empty($input)) {
            return false;
        }
        
        $storedCaptcha = $_SESSION[$sessionKey] ?? '';
        
        // Nettoyer et comparer
        $input = strtolower(trim($input));
        $storedCaptcha = strtolower(trim($storedCaptcha));
        
        // Détruire le CAPTCHA après utilisation
        unset($_SESSION[$sessionKey]);
        
        return $input === $storedCaptcha;
    }
    
    /**
     * Valide un code de réduction
     */
    public static function discountCode($code, $validCodes = []) {
        if (empty($code)) {
            return false;
        }
        
        $code = strtoupper(trim($code));
        
        // Vérifier le format basique
        if (!preg_match('/^[A-Z0-9_-]{3,20}$/', $code)) {
            return false;
        }
        
        // Si des codes valides sont fournis, vérifier contre eux
        if (!empty($validCodes)) {
            return in_array($code, $validCodes);
        }
        
        return true;
    }
    
    /**
     * Valide une couleur hexadécimale
     */
    public static function hexColor($color) {
        if (empty($color)) {
            return false;
        }
        
        return preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $color) === 1;
    }
    
    /**
     * Valide un slug URL
     */
    public static function slug($slug) {
        if (empty($slug)) {
            return false;
        }
        
        return preg_match('/^[a-z0-9\-]+$/', $slug) === 1;
    }
    
    /**
     * Valide un UUID
     */
    public static function uuid($uuid) {
        if (empty($uuid)) {
            return false;
        }
        
        $pattern = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i';
        return preg_match($pattern, $uuid) === 1;
    }
    
    /**
     * Valide un JSON
     */
    public static function json($string) {
        if (empty($string)) {
            return false;
        }
        
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }
    
    /**
     * Valide un numéro de TVA (format UE)
     */
    public static function vatNumber($vat) {
        if (empty($vat)) {
            return false;
        }
        
        $vat = strtoupper(str_replace(' ', '', $vat));
        
        // Format basique pour l'UE
        $pattern = '/^[A-Z]{2}[A-Z0-9]{2,13}$/';
        return preg_match($pattern, $vat) === 1;
    }
}
?>