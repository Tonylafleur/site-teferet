<?php

class SQLInjectionProtection {
    public static function escapeLike($string) {
        return str_replace(['%', '_'], ['\%', '\_'], $string);
    }
    
    public static function detectSQLInjection($input) {
        $patterns = [
            '/(\s|^)(UNION|SELECT|INSERT|UPDATE|DELETE|DROP|CREATE|ALTER)(\s|$)/i',
            '/\b(OR|AND)\s+[\w]+\s*=\s*[\w]+\b/i',
            '/(\-\-|#|\/\*)/',
            '/\b(WAITFOR|DELAY)\b/i',
            '/(EXEC|EXECUTE|EXECSP)\s*\(/i'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }
        
        return false;
    }
    
    public static function validateInput($input) {
        if (self::detectSQLInjection($input)) {
            throw new Exception('Tentative d injection SQL détectée');
        }
        return $input;
    }
}