<?php
require_once __DIR__ . '/../utils/InputValidator.php';

class ValidationMiddleware {
    private static $validator;
    
    /**
     * Initialiser le validateur
     */
    public static function init() {
        if (self::$validator === null) {
            self::$validator = new InputValidator();
        }
    }
    
    /**
     * Valider les données d'entrée selon des règles
     */
    public static function validate($data, $rules) {
        self::init();
        
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? '';
            $fieldErrors = self::validateField($value, $rule, $field);
            
            if (!empty($fieldErrors)) {
                $errors[$field] = $fieldErrors;
            }
        }
        
        return [
            'success' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Valider un champ individuel
     */
    private static function validateField($value, $rules, $fieldName) {
        $errors = [];
        $rules = is_array($rules) ? $rules : explode('|', $rules);
        
        foreach ($rules as $rule) {
            $ruleParts = explode(':', $rule);
            $ruleName = $ruleParts[0];
            $ruleValue = $ruleParts[1] ?? null;
            
            switch ($ruleName) {
                case 'required':
                    if (empty($value)) {
                        $errors[] = "Le champ $fieldName est obligatoire.";
                    }
                    break;
                    
                case 'email':
                    if (!empty($value) && !self::$validator->validateEmail($value)) {
                        $errors[] = "Le champ $fieldName doit être un email valide.";
                    }
                    break;
                    
                case 'numeric':
                    if (!empty($value) && !is_numeric($value)) {
                        $errors[] = "Le champ $fieldName doit être numérique.";
                    }
                    break;
                    
                case 'min':
                    if (!empty($value) && strlen($value) < $ruleValue) {
                        $errors[] = "Le champ $fieldName doit contenir au moins $ruleValue caractères.";
                    }
                    break;
                    
                case 'max':
                    if (!empty($value) && strlen($value) > $ruleValue) {
                        $errors[] = "Le champ $fieldName ne peut pas dépasser $ruleValue caractères.";
                    }
                    break;
                    
                case 'min_value':
                    if (!empty($value) && $value < $ruleValue) {
                        $errors[] = "Le champ $fieldName doit être au moins $ruleValue.";
                    }
                    break;
                    
                case 'max_value':
                    if (!empty($value) && $value > $ruleValue) {
                        $errors[] = "Le champ $fieldName ne peut pas dépasser $ruleValue.";
                    }
                    break;
                    
                case 'url':
                    if (!empty($value) && !self::$validator->validateUrl($value)) {
                        $errors[] = "Le champ $fieldName doit être une URL valide.";
                    }
                    break;
                    
                case 'alpha':
                    if (!empty($value) && !ctype_alpha(str_replace(' ', '', $value))) {
                        $errors[] = "Le champ $fieldName ne peut contenir que des lettres.";
                    }
                    break;
                    
                case 'alphanumeric':
                    if (!empty($value) && !ctype_alnum(str_replace(' ', '', $value))) {
                        $errors[] = "Le champ $fieldName ne peut contenir que des lettres et chiffres.";
                    }
                    break;
            }
        }
        
        return $errors;
    }
    
    /**
     * Sanitizer les données
     */
    public static function sanitize($data, $rules) {
        self::init();
        
        $sanitized = [];
        
        foreach ($rules as $field => $type) {
            $value = $data[$field] ?? '';
            $sanitized[$field] = self::$validator->sanitize($value, $type);
        }
        
        return $sanitized;
    }
}
?>