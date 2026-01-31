<?php
require_once __DIR__ . '/BaseController.php';

/**
 * PageController - Pages statiques (politique de confidentialité, conditions, etc.)
 */
class PageController extends BaseController {
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Page Politique de Confidentialité
     */
    public function privacyPolicy() {
        $this->rateLimit('page_' . $this->getClientIp(), 60, 300);
        
        $pageTitle = 'Politique de Confidentialité - Teferet Cosmétiques';
        $pageDescription = 'Découvrez notre politique de confidentialité et comment nous protégeons vos données';
        
        require_once __DIR__ . '/../views/pages/privacy-policy.php';
    }
    
    /**
     * Page Conditions Générales d'Utilisation
     */
    public function termsOfService() {
        $this->rateLimit('page_' . $this->getClientIp(), 60, 300);
        
        $pageTitle = 'Conditions d\'Utilisation - Teferet Cosmétiques';
        $pageDescription = 'Consultez nos conditions générales d\'utilisation';
        
        require_once __DIR__ . '/../views/pages/terms-of-service.php';
    }
    
    /**
     * Page Politique de Livraison
     */
    public function shippingPolicy() {
        $this->rateLimit('page_' . $this->getClientIp(), 60, 300);
        
        $pageTitle = 'Politique de Livraison - Teferet Cosmétiques';
        $pageDescription = 'Informations sur les frais et délais de livraison';
        
        require_once __DIR__ . '/../views/pages/shipping-policy.php';
    }
    
    /**
     * Page Politique de Retour
     */
    public function returnPolicy() {
        $this->rateLimit('page_' . $this->getClientIp(), 60, 300);
        
        $pageTitle = 'Politique de Retour - Teferet Cosmétiques';
        $pageDescription = 'Consultez les conditions de retour et de remboursement';
        
        require_once __DIR__ . '/../views/pages/return-policy.php';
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
?>
