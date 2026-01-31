<?php
require_once __DIR__ . '/BaseController.php';

class CartController extends BaseController {
    private $cartModel;
    private $productModel;
    
    public function __construct() {
        parent::__construct();
        $this->cartModel = new Cart();
        $this->productModel = new Product();
    }
    
    /**
     * Afficher le panier
     */
    public function show() {
        $cartItems = $this->cartModel->getCartItems();
        $total = $this->cartModel->getTotal();
        
        require_once 'app/views/cart/index.php';
    }
    
    /**
     * Ajouter au panier
     */
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['error' => 'Méthode non autorisée'], 405);
            return;
        }
        
        // Validation CSRF
        if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->jsonResponse(['error' => 'Token de sécurité invalide'], 403);
            return;
        }
        
        // Rate limiting
        $this->rateLimit('cart_add_' . $this->getClientIp(), 30, 60);
        
        $productId = intval($_POST['product_id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 1);
        
        // Validation
        if ($productId <= 0) {
            $this->jsonResponse(['error' => 'Produit invalide'], 400);
            return;
        }
        
        if ($quantity <= 0 || $quantity > 100) {
            $this->jsonResponse(['error' => 'Quantité invalide'], 400);
            return;
        }
        
        // Vérifier que le produit existe et est en stock
        $product = $this->productModel->getById($productId);
        if (!$product || !$product['is_active']) {
            $this->jsonResponse(['error' => 'Produit non disponible'], 404);
            return;
        }
        
        if ($product['stock'] < $quantity) {
            $this->jsonResponse(['error' => 'Stock insuffisant'], 400);
            return;
        }
        
        // Ajouter au panier
        $result = $this->cartModel->addToCart($productId, $quantity);
        
        if ($result['success']) {
            // Journalisation pour les utilisateurs connectés
            if (SecureSession::isAuthenticated()) {
                $this->logSecurityEvent("Produit ajouté au panier: $productId x$quantity", SecureSession::get('user_id'));
            }
            
            $this->jsonResponse([
                'message' => 'Produit ajouté au panier',
                'cart_count' => $this->cartModel->getItemCount(),
                'cart_total' => $this->cartModel->getTotal()
            ]);
        } else {
            $this->jsonResponse(['error' => $result['message']], 500);
        }
    }
    
    /**
     * Récupérer le nombre d'articles (AJAX)
     */
    public function getCount() {
        $count = $this->cartModel->getItemCount();
        $this->jsonResponse(['count' => $count]);
    }
}
?>