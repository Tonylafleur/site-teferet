<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class HomeController extends BaseController {
    private $productModel;
    private $categoryModel;
    
    public function __construct() {
        parent::__construct();
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }
    
    /**
     * Page d'accueil
     */
    public function index() {
        // Rate limiting pour la page d'accueil (Sécurité)
        $this->rateLimit('home_' . $this->getClientIp(), 60, 300);
        
        // Récupération des données via les méthodes que nous avons créées dans les modèles
        $featuredProducts = $this->productModel->getFeatured(8);
        $newProducts = $this->productModel->getNewest(8);
        $popularProducts = $this->productModel->getPopular(8); // Méthode ajoutée à Product.php
        $categories = $this->categoryModel->getFeatured(6);    // Méthode ajoutée à Category.php
        
        // Affichage via le moteur de rendu du BaseController
        // Cela injecte les variables et enveloppe la vue dans layouts/main.php
        $this->render('home/index', [
            'pageTitle' => 'Accueil - Teferet Cosmétiques',
            'featuredProducts' => $featuredProducts,
            'newProducts' => $newProducts,
            'popularProducts' => $popularProducts,
            'categories' => $categories
        ]);
    }
    
    /**
     * Page de contact
     */
    public function contact() {
        // Gestion de la soumission du formulaire (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Validation CSRF
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->redirectWithError('/contact', 'Token de sécurité invalide.');
                return;
            }
            
            // 2. Rate limiting (Anti-spam)
            $this->rateLimit('contact_' . $this->getClientIp(), 3, 3600);
            
            // 3. Validation des champs
            $validation = $this->validateContactData($_POST);
            if (!$validation['success']) {
                // On redirige avec les erreurs et les anciennes données (si géré par le BaseController)
                $this->redirectWithError('/contact', $validation['message']);
                return;
            }
            
            // 4. Nettoyage
            $contactData = [
                'name' => $this->sanitize($_POST['name']),
                'email' => $this->sanitize($_POST['email'], 'email'),
                'subject' => $this->sanitize($_POST['subject']),
                'message' => $this->sanitize($_POST['message']),
                'ip_address' => $this->getClientIp()
            ];
            
            // 5. Envoi
            if ($this->sendContactEmail($contactData)) {
                $this->logSecurityEvent("Formulaire de contact soumis: " . $contactData['email']);
                $this->redirectWithFlash('/contact', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.', 'success');
            } else {
                $this->redirectWithError('/contact', 'Une erreur est survenue lors de l\'envoi du message. Veuillez réessayer.');
            }
            return;
        }
        
        // Affichage du formulaire (GET)
        $this->render('home/contact', [
            'pageTitle' => 'Nous contacter - Teferet Cosmétiques',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }
    
    /**
     * Page À propos
     */
    public function about() {
        $this->render('home/about', [
            'pageTitle' => 'Notre Histoire - Teferet Cosmétiques'
        ]);
    }
    
    /**
     * Validation des données de contact
     */
    private function validateContactData($data) {
        $errors = [];
        
        if (empty($data['name']) || strlen($data['name']) < 2) {
            $errors[] = 'Le nom doit contenir au moins 2 caractères.';
        }
        
        if (empty($data['email']) || !$this->validateEmail($data['email'])) {
            $errors[] = 'Email invalide.';
        }
        
        if (empty($data['subject']) || strlen($data['subject']) < 5) {
            $errors[] = 'Le sujet doit contenir au moins 5 caractères.';
        }
        
        if (empty($data['message']) || strlen($data['message']) < 10) {
            $errors[] = 'Le message doit contenir au moins 10 caractères.';
        }
        
        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => implode(' ', $errors)
            ];
        }
        
        return ['success' => true];
    }
    
    /**
     * Envoi d'email de contact
     */
    private function sendContactEmail($data) {
        $to = 'contact@teferet.com'; // À configurer dans config.php idéalement
        $subject = 'Nouveau message de contact: ' . $data['subject'];
        $message = "
            Nouveau message reçu depuis le site web Teferet :
            ------------------------------------------------
            Nom: {$data['name']}
            Email: {$data['email']}
            IP: {$data['ip_address']}
            
            Message:
            {$data['message']}
        ";
        
        $headers = [
            'From' => 'noreply@teferet.com',
            'Reply-To' => $data['email'],
            'X-Mailer' => 'PHP/' . phpversion(),
            'Content-Type' => 'text/plain; charset=utf-8'
        ];
        
        // Utilisation de @ pour éviter les warnings en local si pas de serveur SMTP configuré
        return @mail($to, $subject, $message, $headers);
    }
}
?>