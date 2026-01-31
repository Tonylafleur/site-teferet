<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class ProductController extends BaseController {
    private Product $productModel;
    private Category $categoryModel;
    private const PRODUCTS_PER_PAGE = 12;

    public function __construct() {
        parent::__construct();
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }
    
    /**
     * Liste des produits (Page Boutique / Shop)
     */
    public function index(): void {
        // 1. Récupération et nettoyage
        $page = max(1, filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1);
        $search = isset($_GET['q']) ? $this->sanitize($_GET['q']) : ''; 
        $categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: null;
        
        $sort = $_GET['sort'] ?? 'name';
        $order = $_GET['order'] ?? 'asc';
        
        // Validation whitelist
        $allowedSort = ['name', 'price', 'created_at'];
        $allowedOrder = ['asc', 'desc'];
        
        if (!in_array($sort, $allowedSort, true)) $sort = 'name';
        if (!in_array($order, $allowedOrder, true)) $order = 'asc';
        
        // 2. Appels aux modèles
        $products = $this->productModel->getAllActive(
            $page, 
            self::PRODUCTS_PER_PAGE, 
            $search, 
            $categoryId, 
            $sort, 
            $order
        );
        
        $totalProducts = $this->productModel->getActiveCount($search, $categoryId);
        $categories = $this->categoryModel->getAll();
        $totalPages = (int) ceil($totalProducts / self::PRODUCTS_PER_PAGE);
        
        // 3. Préparation des données pour la vue
        $data = [
            'pageTitle' => 'Boutique - Teferet Cosmétiques',
            'products' => $products,
            'categories' => $categories,
            'totalProducts' => $totalProducts,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'currentSort' => $sort,
            'currentOrder' => $order,
            'currentCategory' => $categoryId,
            'searchQuery' => $search
        ];

        // 4. Rendu avec le layout
        // MODIFICATION ICI : On appelle la vue située dans le dossier 'shops'
        $this->render('shops/index', $data);
    }
    
    /**
     * Détails d'un produit
     */
    public function show(): void {
        // Récupération de l'ID via GET
        $productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$productId) {
            $this->redirectWithFlash('/produits', 'Identifiant produit invalide.', 'error');
            return;
        }
        
        $product = $this->productModel->getById($productId);
        
        if (!$product || (isset($product['is_active']) && !$product['is_active'])) {
             $this->redirectWithFlash('/produits', 'Ce produit n\'est plus disponible.', 'error');
             return;
        }
        
        // Produits similaires
        $catId = $product['category_id'] ?? null;
        $relatedProducts = $catId ? $this->productModel->getRelated($productId, (int)$catId, 4) : [];
        
        // Note: Je laisse 'products/show' ici car nous avons créé ce fichier précédemment.
        // Si tu souhaites aussi déplacer la vue détail dans 'shops', change ceci en 'shops/show'.
        $this->render('products/show', [
            'pageTitle' => $product['name'] . ' - Teferet Cosmétiques',
            'product' => $product,
            'relatedProducts' => $relatedProducts
        ]);
    }
}
?>