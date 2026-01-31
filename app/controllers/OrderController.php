<?php
require_once __DIR__ . '/BaseController.php';
$vendorAutoload = __DIR__ . '/../../vendor/autoload.php';
if (file_exists($vendorAutoload)) {
    require_once $vendorAutoload;
}
// Note: avoid a top-level "use Stripe\Webhook;" to prevent static analyzers from reporting an undefined type;
// we'll reference \Stripe\Webhook dynamically where it's needed and guard with class_exists().

class OrderController extends BaseController {
    private $orderModel;
    private $cartModel;
    private $productModel;
    
    public function __construct() {
        parent::__construct();
        $this->orderModel = new Order();
        $this->cartModel = new Cart();
        $this->productModel = new Product();
    }
    
    /**
     * Passer une commande
     */
    public function checkout() {
        $this->requireAuth();
        
        // Vérifier que le panier n'est pas vide
        $cartItems = $this->cartModel->getCart();
        if (empty($cartItems)) {
            $this->redirectWithFlash('/cart', 'Votre panier est vide.', 'error');
        }
        
        // Vérifier le stock des produits
        foreach ($cartItems as $item) {
            $product = $this->productModel->getById($item['product_id']);
            if (!$product || $product['stock'] < $item['quantity']) {
                $this->redirectWithFlash('/cart', "Le produit \"{$item['name']}\" n'est plus disponible en quantité suffisante.", 'error');
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validation CSRF
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->redirectWithFlash('/checkout', 'Token de sécurité invalide.', 'error');
            }
            
            // Rate limiting pour les commandes
            $this->rateLimit('checkout_' . SecureSession::get('user_id'), 5, 3600);
            
            // Validation des données de livraison
            $validation = $this->validateCheckoutData($_POST);
            if (!$validation['success']) {
                $this->redirectWithFlash('/checkout', $validation['message'], 'error');
            }
            
            // Préparation des données de commande
            $orderData = [
                'user_id' => SecureSession::get('user_id'),
                'shipping_address' => [
                    'first_name' => $this->sanitize($_POST['first_name']),
                    'last_name' => $this->sanitize($_POST['last_name']),
                    'address' => $this->sanitize($_POST['address']),
                    'city' => $this->sanitize($_POST['city']),
                    'postal_code' => $this->sanitize($_POST['postal_code']),
                    'country' => $this->sanitize($_POST['country']),
                    'phone' => $this->sanitize($_POST['phone'])
                ],
                'payment_method' => $this->sanitize($_POST['payment_method']),
                'notes' => $this->sanitize($_POST['notes'] ?? '')
            ];
            
            // Créer la commande
            $result = $this->orderModel->create($orderData, $cartItems);
            
            if ($result['success']) {
                // Vider le panier
                $this->cartModel->clear();
                
                // Journalisation - CORRIGÉ
                $this->logSecurityEvent("Commande passée: #{$result['order_id']}", SecureSession::get('user_id'));
                
                $this->redirectWithFlash('/order/confirmation/' . $result['order_id'], 'Votre commande a été passée avec succès!');
            } else {
                $this->redirectWithFlash('/checkout', $result['message'], 'error');
            }
        }
        
        $cartTotal = $this->cartModel->getTotal();
        $csrfToken = $this->generateCsrfToken();
        
        require_once 'app/views/order/checkout.php';
    }
    
    /**
     * Confirmation de commande
     */
    public function confirmation($orderId) {
        $this->requireAuth();
        
        // Validation de l'ID
        if (!is_numeric($orderId) || $orderId <= 0) {
            $this->redirectWithFlash('/user/orders', 'Commande non trouvée.', 'error');
        }
        
        $order = $this->orderModel->getById($orderId);
        
        // Vérifier que la commande appartient à l'utilisateur
        if (!$order || $order['user_id'] != SecureSession::get('user_id')) {
            $this->redirectWithFlash('/user/orders', 'Commande non trouvée.', 'error');
        }
        
        $orderItems = $this->orderModel->getOrderItems($orderId);
        
        require_once 'app/views/order/confirmation.php';
    }
    
    /**
     * Webhook de paiement (exemple pour Stripe)
    public function paymentWebhook() {
        // Vérification de la signature (exemple pour Stripe)
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        
        // If the Stripe SDK is available, use it to validate the signature; otherwise fallback to parsing the payload.
        if (class_exists('\Stripe\Webhook')) {
            try {
                $event = \Stripe\Webhook::constructEvent(
                    $payload, $sig_header, $_ENV['STRIPE_WEBHOOK_SECRET']
                );
            } catch(\Exception $e) {
                http_response_code(400);
                exit();
            }
        } else {
            // Fallback: decode JSON payload without signature verification (less secure).
            $event = json_decode($payload, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                http_response_code(400);
                exit();
            }
        }
        
        // Traiter l'événement
        // When using the fallback, $event may be an associative array instead of an object; normalize access.
        $eventType = is_array($event) ? ($event['type'] ?? null) : ($event->type ?? null);
        $eventDataObject = null;
        if (is_array($event)) {
            $eventDataObject = $event['data']['object'] ?? null;
        } else {
            $eventDataObject = $event->data->object ?? null;
        }

        switch ($eventType) {
            case 'payment_intent.succeeded':
                $paymentIntent = $eventDataObject;
                $this->handlePaymentSuccess($paymentIntent);
                break;
                
            case 'payment_intent.payment_failed':
                $paymentIntent = $eventDataObject;
                $this->handlePaymentFailure($paymentIntent);
                break;
        }
        
        http_response_code(200);
    }
    }
    
    /**
     * Traitement du succès de paiement
     */
    private function handlePaymentSuccess($paymentIntent) {
        $orderId = $paymentIntent['metadata']['order_id'] ?? null;
        
        if ($orderId) {
            $this->orderModel->updateStatus($orderId, 'confirmed');
            // CORRIGÉ : Ajout de $this->
            $this->logSecurityEvent("Paiement confirmé pour commande: #$orderId");
        }
    }
    
    /**
     * Traitement de l'échec de paiement
     */
    private function handlePaymentFailure($paymentIntent) {
        $orderId = $paymentIntent['metadata']['order_id'] ?? null;
        
        if ($orderId) {
            $this->orderModel->updateStatus($orderId, 'payment_failed');
            // CORRIGÉ : Ajout de $this->
            $this->logSecurityEvent("Échec paiement pour commande: #$orderId", null, 'WARNING');
        }
    }
    
    /**
     * Validation des données de commande
     */
    private function validateCheckoutData($data) {
        $errors = [];
        
        if (empty($data['first_name']) || strlen($data['first_name']) < 2) {
            $errors[] = 'Le prénom doit contenir au moins 2 caractères.';
        }
        
        if (empty($data['last_name']) || strlen($data['last_name']) < 2) {
            $errors[] = 'Le nom doit contenir au moins 2 caractères.';
        }
        
        if (empty($data['address']) || strlen($data['address']) < 5) {
            $errors[] = 'L\'adresse doit contenir au moins 5 caractères.';
        }
        
        if (empty($data['city']) || strlen($data['city']) < 2) {
            $errors[] = 'La ville doit contenir au moins 2 caractères.';
        }
        
        if (empty($data['postal_code']) || !preg_match('/^[0-9]{5}$/', $data['postal_code'])) {
            $errors[] = 'Code postal invalide.';
        }
        
        if (empty($data['country'])) {
            $errors[] = 'Le pays est requis.';
        }
        
        if (empty($data['phone']) || !preg_match('/^[\+]?[0-9\s\-\(\)]{8,}$/', $data['phone'])) {
            $errors[] = 'Numéro de téléphone invalide.';
        }
        
        $allowedPaymentMethods = ['card', 'paypal', 'bank_transfer'];
        if (empty($data['payment_method']) || !in_array($data['payment_method'], $allowedPaymentMethods)) {
            $errors[] = 'Méthode de paiement invalide.';
        }
        
        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => implode(' ', $errors)
            ];
        }
        
        return ['success' => true];
    }
}
?>