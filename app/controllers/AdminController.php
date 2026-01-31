<?php
require_once __DIR__ . '/BaseController.php';
// Inclusion des modèles nécessaires
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Category.php';

class AdminController extends BaseController {
    private $userModel;
    private $productModel;
    private $orderModel;
    private $categoryModel;
    
    public function __construct() {
        parent::__construct();
        // Instanciation des modèles
        $this->userModel = new User();
        $this->productModel = new Product();
        $this->orderModel = new Order();
        $this->categoryModel = new Category();
        
        // Vérifier les permissions admin pour TOUTES les méthodes de ce contrôleur
        $this->requireAdmin();
    }
    
    /**
     * Tableau de bord administrateur
     */
    public function dashboard() {
        // Rate limiting spécifique à l'admin
        $userId = $_SESSION['user']['id'] ?? 'unknown';
        $this->rateLimit('admin_dashboard_' . $userId, 60, 300);
        
        // Récupération des statistiques
        $stats = [
            'total_users' => $this->userModel->countAll(),
            'total_products' => $this->productModel->countAll(),
            'total_orders' => $this->orderModel->countAll(),
            'recent_orders' => $this->orderModel->getRecent(10),
            'pending_orders' => $this->orderModel->countByStatus('pending'),
            // AJOUTS POUR LA VUE DASHBOARD :
            'total_revenue' => $this->orderModel->getTotalRevenue(), // Requis pour la carte "Chiffre d'affaires"
            'out_of_stock' => $this->productModel->countOutOfStock() // Requis pour la carte "Rupture"
        ];
        
        // Récupération des listes pour les widgets du bas
        $recentOrders = $this->orderModel->getRecent(5);
        $lowStockProducts = $this->productModel->getLowStock(5);

        $this->logSecurityEvent('Accès tableau de bord admin', $userId);
        
        $this->render('admin/dashboard', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts
        ]);
    }

    /**
     * Gestion des produits (Liste)
     */
    public function products() {
        $page = max(1, intval($_GET['page'] ?? 1));
        $search = isset($_GET['search']) ? $this->sanitize($_GET['search']) : '';
        $categoryId = isset($_GET['category']) ? intval($_GET['category']) : null;
        
        // Récupération via le modèle Product
        $products = $this->productModel->getAllAdmin($page, 20, $search, $categoryId);
        $totalProducts = $this->productModel->getCountAdmin($search, $categoryId);
        
        $categories = $this->categoryModel->getAll();

        $this->render('admin/products', [
            'products' => $products,
            'totalProducts' => $totalProducts,
            'categories' => $categories,
            'currentPage' => $page,
            'search' => $search
        ]);
    }
    
    /**
     * Créer un produit (Formulaire + Traitement)
     */
    public function create() {
        // Si méthode POST -> Traitement
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->redirectWithFlash('/admin/products/create', 'Token de sécurité invalide.', 'error');
                return;
            }
            
            // Validation des données
            $validation = $this->validateProductData($_POST);
            if (!$validation['success']) {
                $this->redirectWithFlash('/admin/products/create', $validation['message'], 'error');
                return;
            }
            
            // Préparation des données
            $productData = [
                'name' => $this->sanitize($_POST['name']),
                'description' => $this->sanitize($_POST['description']),
                'price' => floatval($_POST['price']),
                'stock' => intval($_POST['stock']),
                'weight' => floatval($_POST['weight'] ?? 0),
                'essence' => $this->sanitize($_POST['essence'] ?? ''),
                'category_id' => intval($_POST['category_id']),
                'ingredients' => $this->sanitize($_POST['ingredients'] ?? ''),
                'benefits' => $this->sanitize($_POST['benefits'] ?? ''),
                'usage_instructions' => $this->sanitize($_POST['usage_instructions'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'meta_title' => $this->sanitize($_POST['meta_title'] ?? ''),
                'meta_description' => $this->sanitize($_POST['meta_description'] ?? '')
            ];
            
            // Gestion de l'image
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                
                $uploadResult = $this->handleUpload($_FILES['image'], ['jpg', 'jpeg', 'png', 'webp']);
                if ($uploadResult['success']) {
                    $productData['image'] = $uploadResult['filename'];
                } else {
                    $this->redirectWithFlash('/admin/products/create', 'Erreur image: ' . $uploadResult['error'], 'error');
                    return;
                }
            }

            // Gestion du PDF (Notice)
            if (isset($_FILES['instructions_file']) && $_FILES['instructions_file']['error'] === UPLOAD_ERR_OK) {
                $pdfResult = $this->handleUpload($_FILES['instructions_file'], ['pdf']);
                if ($pdfResult['success']) {
                    $productData['instructions_file'] = $pdfResult['filename'];
                }
            }
            
            // Appel à la méthode create du Modèle
            if ($this->productModel->create($productData)) {
                $this->logSecurityEvent("Produit créé: " . $productData['name']);
                $this->redirectWithFlash('/admin/products', 'Produit créé avec succès.', 'success');
            } else {
                $this->redirectWithFlash('/admin/products/create', 'Erreur lors de l\'enregistrement en base.', 'error');
            }
            return;
        }
        
        // Si méthode GET -> Affichage Formulaire
        $categories = $this->categoryModel->getAll();
        $essences = $this->productModel->getDistinctEssences();

        // Rendu de la vue que nous avons créée précédemment
        $this->render('products/create', [
            'categories' => $categories,
            'essences' => $essences
        ]);
    }

    /**
     * Mémorise la création pour le routage alias
     */
    public function createProduct() {
        return $this->create();
    }
    
    /**
     * Éditer un produit
     */
    public function edit() {
        // On récupère l'ID soit par POST (hidden) soit par GET
        $id = $_POST['id'] ?? $_GET['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            $this->redirectWithFlash('/admin/products', 'ID produit manquant.', 'error');
            return;
        }

        // Récupération via getById
        $product = $this->productModel->getById((int)$id);
        if (!$product) {
            $this->redirectWithFlash('/admin/products', 'Produit introuvable.', 'error');
            return;
        }
        
        // Traitement POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->redirectWithFlash("/admin/products/edit?id=$id", 'Token invalide.', 'error');
                return;
            }
            
            $validation = $this->validateProductData($_POST);
            if (!$validation['success']) {
                $this->redirectWithFlash("/admin/products/edit?id=$id", $validation['message'], 'error');
                return;
            }
            
            $updateData = [
                'name' => $this->sanitize($_POST['name']),
                'description' => $this->sanitize($_POST['description']),
                'price' => floatval($_POST['price']),
                'stock' => intval($_POST['stock']),
                'weight' => floatval($_POST['weight'] ?? 0),
                'essence' => $this->sanitize($_POST['essence'] ?? ''),
                'category_id' => intval($_POST['category_id']),
                'ingredients' => $this->sanitize($_POST['ingredients'] ?? ''),
                'benefits' => $this->sanitize($_POST['benefits'] ?? ''),
                'usage_instructions' => $this->sanitize($_POST['usage_instructions'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'meta_title' => $this->sanitize($_POST['meta_title'] ?? ''),
                'meta_description' => $this->sanitize($_POST['meta_description'] ?? '')
            ];
            
            // Image Update
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = $this->handleUpload($_FILES['image'], ['jpg', 'jpeg', 'png', 'webp']);
                if ($uploadResult['success']) {
                    $updateData['image'] = $uploadResult['filename'];
                    
                }
            }

            // Notice PDF Update
            if (isset($_FILES['instructions_file']) && $_FILES['instructions_file']['error'] === UPLOAD_ERR_OK) {
                $pdfResult = $this->handleUpload($_FILES['instructions_file'], ['pdf']);
                if ($pdfResult['success']) {
                    $updateData['instructions_file'] = $pdfResult['filename'];
                }
            }
            
            // Appel à update du Modèle
            if ($this->productModel->update((int)$id, $updateData)) {
                $this->logSecurityEvent("Produit modifié: ID $id");
                $this->redirectWithFlash('/admin/products', 'Produit mis à jour.', 'success');
            } else {
                $this->redirectWithFlash("/admin/products/edit?id=$id", 'Erreur SQL.', 'error');
            }
            return;
        }
        
        // Affichage Formulaire
        $categories = $this->categoryModel->getAll();
        $essences = $this->productModel->getDistinctEssences();

        $this->render('products/edit', [
            'product' => $product,
            'categories' => $categories,
            'essences' => $essences
        ]);
    }

    // Alias pour le routeur
    public function update() {
        return $this->edit();
    }
    
    /**
     * Supprimer un produit (Action AJAX ou Formulaire POST)
     */
    public function delete() {
        // Sécurité : POST uniquement
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
             $this->redirect('/admin/products');
        }

        if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
             $this->redirectWithFlash('/admin/products', 'Erreur de sécurité.', 'error');
             return;
        }
        
        $id = $_POST['id'] ?? null;
        if ($id && $this->productModel->delete((int)$id)) {
            $this->redirectWithFlash('/admin/products', 'Produit supprimé.', 'success');
        } else {
            $this->redirectWithFlash('/admin/products', 'Erreur suppression.', 'error');
        }
    }

    /**
     * Helpers pour les labels de statut
     */
    public function getStatusLabel($status) {
        $labels = [
            'pending' => 'En attente',
            'confirmed' => 'Confirmée',
            'shipped' => 'Expédiée',
            'delivered' => 'Livrée',
            'cancelled' => 'Annulée'
        ];
        return $labels[$status] ?? ucfirst($status);
    }

    public function getStatusColor($status) {
        $colors = [
            'pending' => 'warning',
            'confirmed' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger'
        ];
        return $colors[$status] ?? 'secondary';
    }
    
    private function validateProductData($data) {
        if (empty($data['name']) || strlen($data['name']) < 2) return ['success' => false, 'message' => 'Nom trop court.'];
        if ($data['price'] <= 0) return ['success' => false, 'message' => 'Prix invalide.'];
        if (empty($data['category_id'])) return ['success' => false, 'message' => 'Catégorie requise.'];
        
        return ['success' => true];
    }

    /**
     * Page Statistiques avancées
     */
    public function statistics() {
        $userId = $_SESSION['user']['id'] ?? 'unknown';
        $this->rateLimit('admin_stats_' . $userId, 60, 300);

        // 1. Stats Commandes & Revenus
        $orderStats = [
            'total_revenue' => $this->orderModel->getTotalRevenue(),
            'total_orders' => $this->orderModel->countAll(),
            'pending_orders' => $this->orderModel->countByStatus('pending'),
            'delivered_orders' => $this->orderModel->countByStatus('delivered'),
            'cancelled_orders' => $this->orderModel->countByStatus('cancelled'),
        ];
        // Calcul du panier moyen
        $orderStats['average_order_value'] = $orderStats['total_orders'] > 0 
            ? $orderStats['total_revenue'] / $orderStats['total_orders'] 
            : 0;

        // 2. Stats Produits
        $productStats = [
            'total_products' => $this->productModel->countAll(),
            'out_of_stock' => $this->productModel->countOutOfStock()
        ];

        // 3. Stats Utilisateurs
        $userStats = [
            'total_users' => $this->userModel->countAll(),
            // Simulation d'abonnés newsletter si pas de colonne en base
            'newsletter_subscribers' => $this->userModel->getTotalUsersCount('newsletter') 
        ];

        // 4. Stats Catégories
        $categoryStats = [
            'total_categories' => count($this->categoryModel->getAll())
        ];

        // 5. Données pour les graphiques
        $monthlyRevenue = $this->orderModel->getMonthlyRevenue(6);
        $bestSellers = $this->productModel->getBestSellers(5); 

        $this->render('admin/statistics', [
            'orderStats' => $orderStats,
            'productStats' => $productStats,
            'userStats' => $userStats,
            'categoryStats' => $categoryStats,
            'monthlyRevenue' => $monthlyRevenue,
            'bestSellers' => $bestSellers
        ]);
    }

    public function orders() {
        // 1. Récupération des paramètres
        $page = max(1, intval($_GET['page'] ?? 1));
        $status = isset($_GET['status']) ? $this->sanitize($_GET['status']) : '';
        
        // 2. Appel au modèle Order!
        $orders = $this->orderModel->getAllOrders($page, 20, $status);
        $totalOrders = $this->orderModel->getTotalOrdersCount($status);
        
        // 3. Envoi à la vue
        $this->render('admin/orders', [
            'orders' => $orders,
            'totalOrders' => $totalOrders,
            'currentStatus' => $status
        ]);
    }

    /**
     * Helper pour la sidebar : Compte les commandes en attente
     * Cette méthode est appelée directement depuis la vue sidebar.php
     */
    public function getPendingOrdersCount() {
        // Vérifie si le modèle est chargé pour éviter les erreurs
        if (isset($this->orderModel)) {
            return $this->orderModel->countByStatus('pending');
        }
        return 0;
    }

     // =========================================================================
    // GESTION DES CATÉGORIES
    // =========================================================================

    public function categories() {
        $categories = $this->categoryModel->getAll();
        $this->render('admin/categories', ['categories' => $categories]);
    }

    public function createCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->redirectWithFlash('/admin/categories/create', 'Erreur CSRF', 'error');
            }

            $data = [
                'name' => $this->sanitize($_POST['name']),
                'description' => $this->sanitize($_POST['description']),
                'slug' => $this->generateSlug($_POST['name']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            // Upload Image Catégorie
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = $this->handleUpload($_FILES['image'], ['jpg', 'png', 'webp']);
                if ($uploadResult['success']) $data['image'] = $uploadResult['filename'];
            }

            if ($this->categoryModel->create($data)) {
                $this->redirectWithFlash('/admin/categories', 'Catégorie créée !', 'success');
            }
            $this->redirectWithFlash('/admin/categories/create', 'Erreur création.', 'error');
        }
        $this->render('categories/create', ['csrfToken' => $this->generateCsrfToken()]);
    }

    public function editCategory() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) $this->redirect('/admin/categories');

        $category = $this->categoryModel->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $this->sanitize($_POST['name']),
                'description' => $this->sanitize($_POST['description']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            
            // Si changement d'image
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = $this->handleUpload($_FILES['image'], ['jpg', 'png', 'webp']);
                if ($uploadResult['success']) $data['image'] = $uploadResult['filename'];
            }

            if ($this->categoryModel->update($id, $data)) {
                $this->redirectWithFlash('/admin/categories', 'Catégorie mise à jour !', 'success');
            }
        }
        
        $this->render('categories/edit', ['category' => $category, 'csrfToken' => $this->generateCsrfToken()]);
    }

    public function deleteCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            // On empêche la suppression si des produits sont liés (à gérer dans le modèle ou ici)
            if ($this->categoryModel->delete($id)) {
                $this->redirectWithFlash('/admin/categories', 'Catégorie supprimée.', 'success');
            } else {
                $this->redirectWithFlash('/admin/categories', 'Impossible de supprimer (contient des produits ?).', 'error');
            }
        }
        $this->redirect('/admin/categories');
    }

    // =========================================================================
    // GESTION DES UTILISATEURS
    // =========================================================================

    public function users() {
        $page = max(1, intval($_GET['page'] ?? 1));
        $search = $this->sanitize($_GET['search'] ?? '');
        
        $users = $this->userModel->getAllUsers($page, 20, $search);
        $totalUsers = $this->userModel->getTotalUsersCount($search);
        
        $this->render('admin/users', [
            'users' => $users, 
            'totalUsers' => $totalUsers, 
            'currentPage' => $page,
            'search' => $search
        ]);
    }

    /**
     * Activer / Désactiver un utilisateur
     */
    public function toggleUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sécurité CSRF
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->redirectWithFlash('/admin/users', 'Erreur de sécurité.', 'error');
                return;
            }

            $id = $_POST['id'] ?? null;
            if ($id && $this->userModel->toggleStatus((int)$id)) {
                $this->redirectWithFlash('/admin/users', 'Statut du client modifié.', 'success');
            } else {
                $this->redirectWithFlash('/admin/users', 'Erreur lors de la modification.', 'error');
            }
        }
        $this->redirect('/admin/users');
    }

    /**
     * Supprimer un utilisateur
     */
    public function deleteUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->redirectWithFlash('/admin/users', 'Erreur de sécurité.', 'error');
                return;
            }

            $id = $_POST['id'] ?? null;
            // On pourrait ajouter une vérification : a-t-il des commandes ?
            if ($this->userModel->delete((int)$id)) {
                $this->redirectWithFlash('/admin/users', 'Client supprimé.', 'success');
            } else {
                $this->redirectWithFlash('/admin/users', 'Erreur suppression.', 'error');
            }
        }
        $this->redirect('/admin/users');
    }

    /**
     * Génère un slug URL-friendly (ex: "Savon Karité" -> "savon-karite")
     * Helper utilisé pour les Produits et les Catégories
     */
    private function generateSlug($text) {
        // Remplace les caractères non lettrés ou non numériques par -
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        
        // Translittération (ex: é -> e)
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        
        // Enlève les caractères indésirables
        $text = preg_replace('~[^-\w]+~', '', $text);
        
        // Trim
        $text = trim($text, '-');
        
        // Enlève les - dupliqués
        $text = preg_replace('~-+~', '-', $text);
        
        // Minuscule
        $text = strtolower($text);
        
        if (empty($text)) {
            return 'n-a';
        }
        
        return $text;
    }

    /**
     * Créer un nouvel utilisateur (Admin ou Client)
     */
    public function createUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->redirectWithFlash('/admin/users/create', 'Erreur de sécurité.', 'error');
                return;
            }

            // Récupération des champs
            $firstName = $_POST['first_name'] ?? '';
            $lastName  = $_POST['last_name'] ?? '';
            $email     = $this->sanitize($_POST['email'] ?? '', 'email');
            $password  = $_POST['password'] ?? '';
            
            if (empty($firstName) || empty($email) || empty($password)) {
                $this->redirectWithFlash('/admin/users/create', 'Champs obligatoires manquants.', 'error');
                return;
            }

            if ($this->userModel->emailExists($email)) {
                $this->redirectWithFlash('/admin/users/create', 'Cet email existe déjà.', 'error');
                return;
            }

            // FUSION : On combine Prénom et Nom pour la colonne 'name' de ta BDD
            $fullName = trim($firstName . ' ' . $lastName);

            $userData = [
                'name'      => $fullName, // Correspond à ta colonne 'name'
                'email'     => $email,
                'password'  => $password,
                'phone'     => $this->sanitize($_POST['phone'] ?? ''),
                'role'      => $_POST['role'] ?? 'user',
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if ($this->userModel->createFromAdmin($userData)) {
                $this->redirectWithFlash('/admin/users', 'Le compte a été créé avec succès.', 'success');
            } else {
                $this->redirectWithFlash('/admin/users/create', 'Erreur technique lors de la création.', 'error');
            }
            return;
        }

        $this->render('users/create', ['csrfToken' => $this->generateCsrfToken()]);
    }

}
?>