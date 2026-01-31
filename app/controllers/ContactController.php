<?php
require_once __DIR__ . '/BaseController.php';

/**
 * ContactController - Gestion du formulaire de contact
 */
class ContactController extends BaseController {
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Page de contact avec formulaire
     */
    public function index() {
        // Rate limiting
        $this->rateLimit('contact_view_' . $this->getClientIp(), 60, 300);
        
        $pageTitle = 'Contact - Teferet Cosmétiques';
        $pageDescription = 'Nous contacter pour toute question ou demande d\'information';
        
        $csrfToken = $this->generateCsrfToken();
        
        require_once __DIR__ . '/../views/contact/index.php';
    }
    
    /**
     * Envoyer le formulaire de contact
     */
    public function send() {
        // Rate limiting strict pour l'envoi
        $this->rateLimit('contact_send_' . $this->getClientIp(), 3, 3600);
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['error' => 'Méthode non autorisée'], 405);
            return;
        }
        
        // Validation CSRF
        if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->jsonResponse(['error' => 'Token de sécurité invalide'], 403);
            return;
        }
        
        // Validation des données
        $rules = [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email',
            'subject' => 'required|min:5|max:200',
            'message' => 'required|min:10|max:5000'
        ];
        
        $errors = $this->validateData($_POST, $rules);
        if (!empty($errors)) {
            $this->jsonResponse(['error' => 'Validation échouée', 'errors' => $errors], 422);
            return;
        }
        
        // Sanitization
        $name = $this->sanitize($_POST['name'], 'string');
        $email = $this->sanitize($_POST['email'], 'email');
        $subject = $this->sanitize($_POST['subject'], 'string');
        $message = $this->sanitize($_POST['message'], 'string');
        
        // Log de sécurité
        log_security_event('contact_form_submitted', $email, 'info');
        
        // Préparation du message email
        $to = getenv('CONTACT_EMAIL') ?: 'contact@teferetcosmetics.com';
        $headers = "From: $email\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";
        $emailSubject = "[Teferet Contact] " . $subject;
        $emailBody = "Nouveau message de contact:\n\n";
        $emailBody .= "Nom: $name\n";
        $emailBody .= "Email: $email\n";
        $emailBody .= "Sujet: $subject\n";
        $emailBody .= "Message:\n$message";
        
        // Envoi du mail
        $mailSent = @mail($to, $emailSubject, $emailBody, $headers);
        
        if ($mailSent) {
            // Réponse de confirmation à l'utilisateur
            $confirmHeaders = "From: noreply@teferetcosmetics.com\r\nContent-Type: text/plain; charset=UTF-8";
            @mail($email, "Confirmation - Message reçu", 
                "Bonjour $name,\n\nMerci pour votre message. Nous vous répondrons dès que possible.\n\nCordialement,\nL'équipe Teferet Cosmétiques");
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Votre message a été envoyé avec succès. Nous vous répondrons dès que possible.'
            ], 200);
        } else {
            $this->jsonResponse(['error' => 'Erreur lors de l\'envoi du message. Veuillez réessayer plus tard.'], 500);
        }
    }
    
    /**
     * Génère un token CSRF
     */
    protected function generateCsrfToken() {
        if (class_exists('CSRFProtection')) {
            return CSRFProtection::generateToken();
        }
        return bin2hex(random_bytes(32));
    }
    
    /**
     * Valide un token CSRF
     */
    protected function validateCsrfToken($token) {
        if (class_exists('CSRFProtection')) {
            return CSRFProtection::validateToken($token);
        }
        return true;
    }
    
    /**
     * Valide les données du contact
     */
    protected function validateData($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? '';
            $ruleArray = explode('|', $rule);
            
            foreach ($ruleArray as $r) {
                if ($r === 'required' && empty($value)) {
                    $errors[$field] = "Le champ $field est obligatoire.";
                    break;
                }
                
                if (strpos($r, 'min:') === 0 && strlen($value) < intval(substr($r, 4))) {
                    $errors[$field] = "Le champ $field doit contenir au moins " . substr($r, 4) . " caractères.";
                    break;
                }
                
                if (strpos($r, 'max:') === 0 && strlen($value) > intval(substr($r, 4))) {
                    $errors[$field] = "Le champ $field ne peut pas dépasser " . substr($r, 4) . " caractères.";
                    break;
                }
                
                if ($r === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "L'email n'est pas valide.";
                    break;
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Sanitize les données
     */
    protected function sanitize($data, $type = 'string') {
        switch ($type) {
            case 'email':
                return filter_var($data, FILTER_SANITIZE_EMAIL);
            case 'int':
                return intval($data);
            case 'string':
            default:
                return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        }
    }
    
    /**
     * Réponse JSON
     */
    protected function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    protected function getClientIp() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        }
        return $ip;
    }
}

// Fonction helper pour log de sécurité
if (!function_exists('log_security_event')) {
    function log_security_event($event, $user, $level = 'info') {
        $timestamp = date('Y-m-d H:i:s');
        $message = "[$timestamp] [$level] Event: $event | User: $user\n";
        error_log($message, 3, __DIR__ . '/../../logs/security.log');
    }
}
?>
