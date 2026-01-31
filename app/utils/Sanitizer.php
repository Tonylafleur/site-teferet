<?php

class Sanitizer {
    
    /**
     * Sanitize une chaîne de caractères
     */
    public static function string($input, $allowHtml = false) {
        if ($input === null) {
            return '';
        }
        
        if (is_array($input)) {
            return array_map(function($item) use ($allowHtml) {
                return self::string($item, $allowHtml);
            }, $input);
        }
        
        $input = (string) $input;
        $input = trim($input);
        
        if ($allowHtml) {
            // Permettre le HTML mais nettoyer les balises dangereuses
            $input = self::cleanHtml($input);
        } else {
            // Échapper tous les caractères HTML
            $input = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        
        return $input;
    }
    
    /**
     * Sanitize un email
     */
    public static function email($input) {
        if (empty($input)) {
            return '';
        }
        
        $email = self::string($input);
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        $email = strtolower(trim($email));
        
        return $email;
    }
    
    /**
     * Sanitize une URL
     */
    public static function url($input) {
        if (empty($input)) {
            return '';
        }
        
        $url = self::string($input);
        $url = filter_var($url, FILTER_SANITIZE_URL);
        
        // S'assurer que l'URL a un protocole
        if (!empty($url) && !preg_match('#^https?://#', $url)) {
            $url = 'https://' . $url;
        }
        
        return $url;
    }
    
    /**
     * Sanitize un entier
     */
    public static function integer($input, $min = null, $max = null) {
        if ($input === null || $input === '') {
            return 0;
        }
        
        if (is_array($input)) {
            return array_map(function($item) use ($min, $max) {
                return self::integer($item, $min, $max);
            }, $input);
        }
        
        $value = filter_var($input, FILTER_SANITIZE_NUMBER_INT);
        $value = (int) $value;
        
        if ($min !== null && $value < $min) {
            $value = $min;
        }
        
        if ($max !== null && $value > $max) {
            $value = $max;
        }
        
        return $value;
    }
    
    /**
     * Sanitize un float
     */
    public static function float($input, $min = null, $max = null, $decimals = 2) {
        if ($input === null || $input === '') {
            return 0.0;
        }
        
        if (is_array($input)) {
            return array_map(function($item) use ($min, $max, $decimals) {
                return self::float($item, $min, $max, $decimals);
            }, $input);
        }
        
        // Nettoyer le nombre
        $value = filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $value = (float) $value;
        
        // Appliquer les limites
        if ($min !== null && $value < $min) {
            $value = (float) $min;
        }
        
        if ($max !== null && $value > $max) {
            $value = (float) $max;
        }
        
        // Arrondir
        return round($value, $decimals);
    }
    
    /**
     * Sanitize un booléen
     */
    public static function boolean($input) {
        if (is_bool($input)) {
            return $input;
        }
        
        if (is_numeric($input)) {
            return (bool) $input;
        }
        
        if (is_string($input)) {
            $input = strtolower(trim($input));
            return in_array($input, ['true', '1', 'yes', 'on', 'y']);
        }
        
        return false;
    }
    
    /**
     * Sanitize du HTML (nettoyage sécurisé)
     */
    public static function html($input) {
        if (empty($input)) {
            return '';
        }
        
        $input = self::string($input, true);
        
        // Liste des balises autorisées
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><code><pre><span><div>';
        $allowedTags .= '<a><img><table><thead><tbody><tr><th><td>';
        $allowedTags .= '<iframe>'; // Pour les embed sécurisés
        
        // Nettoyer le HTML
        $cleaned = strip_tags($input, $allowedTags);
        
        // Nettoyer les attributs dangereux
        $cleaned = self::cleanAttributes($cleaned);
        
        return $cleaned;
    }
    
    /**
     * Nettoyer les attributs HTML dangereux
     */
    private static function cleanAttributes($html) {
        // Supprimer les attributs dangereux
        $dangerousAttributes = [
            'onclick', 'onload', 'onerror', 'onmouseover', 'onmouseout',
            'onkeydown', 'onkeyup', 'onfocus', 'onblur', 'onsubmit',
            'onchange', 'onselect', 'onreset', 'onabort', 'ondblclick',
            'onmousedown', 'onmousemove', 'onmouseup', 'onkeypress',
            'onresize', 'onscroll', 'onunload'
        ];
        
        foreach ($dangerousAttributes as $attr) {
            $html = preg_replace('/\s*' . $attr . '\s*=\s*["\'][^"\']*["\']/i', '', $html);
            $html = preg_replace('/\s*' . $attr . '\s*=\s*[^"\'][^\s>]*/i', '', $html);
        }
        
        // Nettoyer les href et src
        $html = preg_replace_callback('/<(a|img|iframe)\s[^>]*>/i', function($matches) {
            $tag = $matches[0];
            
            // Nettoyer les href
            if (preg_match('/href\s*=\s*["\'](javascript:|data:|vbscript:)/i', $tag)) {
                $tag = preg_replace('/href\s*=\s*["\'][^"\']*["\']/i', '', $tag);
            }
            
            // Nettoyer les src
            if (preg_match('/src\s*=\s*["\'](javascript:|data:|vbscript:)/i', $tag)) {
                $tag = preg_replace('/src\s*=\s*["\'][^"\']*["\']/i', '', $tag);
            }
            
            return $tag;
        }, $html);
        
        return $html;
    }
    
    /**
     * Nettoyer le HTML
     */
    private static function cleanHtml($html) {
        // Échapper les caractères spéciaux d'abord
        $html = htmlspecialchars($html, ENT_NOQUOTES, 'UTF-8');
        
        // Puis permettre certaines balises (optionnel)
        // Cette approche est plus sécurisée que strip_tags
        return $html;
    }
    
    /**
     * Sanitize un nom de fichier
     */
    public static function filename($input) {
        if (empty($input)) {
            return '';
        }
        
        $filename = self::string($input);
        
        // Supprimer les caractères dangereux
        $dangerousChars = ['/', '\\', ':', '*', '?', '"', '<', '>', '|', '..'];
        $filename = str_replace($dangerousChars, '', $filename);
        
        // Limiter la longueur
        if (strlen($filename) > 255) {
            $filename = substr($filename, 0, 255);
        }
        
        return $filename;
    }
    
    /**
     * Sanitize un numéro de téléphone
     */
    public static function phone($input) {
        if (empty($input)) {
            return '';
        }
        
        $phone = self::string($input);
        
        // Garder seulement les chiffres, +, -, espace, parenthèses
        $phone = preg_replace('/[^\d\s\-\+\(\)]/', '', $phone);
        $phone = trim($phone);
        
        return $phone;
    }
    
    /**
     * Sanitize un code postal
     */
    public static function postalCode($input) {
        if (empty($input)) {
            return '';
        }
        
        $postalCode = self::string($input);
        
        // Format international basique
        $postalCode = preg_replace('/[^a-zA-Z0-9\-\s]/', '', $postalCode);
        $postalCode = strtoupper(trim($postalCode));
        
        return $postalCode;
    }
    
    /**
     * Sanitize un prix
     */
    public static function price($input) {
        if (empty($input)) {
            return '0.00';
        }
        
        $price = self::string($input);
        
        // Remplacer la virgule par un point
        $price = str_replace(',', '.', $price);
        
        // Garder seulement les chiffres et le point
        $price = preg_replace('/[^\d\.]/', '', $price);
        
        // S'assurer du format décimal
        if (!strpos($price, '.')) {
            $price .= '.00';
        }
        
        // Arrondir à 2 décimales
        $price = number_format((float) $price, 2, '.', '');
        
        return $price;
    }
    
    /**
     * Sanitize un tableau
     */
    public static function array($input, $callback = null) {
        if (!is_array($input)) {
            return [];
        }
        
        if ($callback && is_callable($callback)) {
            return array_map($callback, $input);
        }
        
        return array_map([self::class, 'string'], $input);
    }
    
    /**
     * Échapper pour SQL (basique - utiliser prepared statements de préférence)
     */
    public static function sql($input, $connection = null) {
        if (empty($input)) {
            return $input;
        }
        
        if (is_array($input)) {
            return array_map([self::class, 'sql'], $input);
        }
        
        // Échappement basique
        $input = str_replace("'", "''", $input);
        $input = str_replace('"', '\"', $input);
        $input = str_replace('\\', '\\\\', $input);
        
        return $input;
    }
}
?>