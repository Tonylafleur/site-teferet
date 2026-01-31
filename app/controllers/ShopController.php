<?php
require_once __DIR__ . '/BaseController.php';

/**
 * ShopController - Gestion des boutiques physiques (Points de vente)
 */
class ShopController extends BaseController {
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Liste de toutes les boutiques
     */
    public function index() {
        // Rate limiting (Sécurité héritée du BaseController)
        $this->rateLimit('shops_' . $this->getClientIp(), 60, 300);
        
        // Données des boutiques (Simulées, pourraient venir d'un ShopModel plus tard)
        $shops = [
            [
                'id' => 1,
                'name' => 'Boutique Dakar',
                'city' => 'Dakar',
                'country' => 'Sénégal',
                'address' => '45 Avenue Bourguiba, Dakar',
                'phone' => '+221 338 601 200',
                'email' => 'dakar@teferetcosmetics.com',
                'opening_hours' => 'Lun-Sam: 09:00-18:00',
                'image' => '/assets/images/shops/dakar.jpg'
            ],
            [
                'id' => 2,
                'name' => 'Boutique Abidjan',
                'city' => 'Abidjan',
                'country' => 'Côte d\'Ivoire',
                'address' => '123 Boulevard de la République, Abidjan',
                'phone' => '+225 20 21 22 23',
                'email' => 'abidjan@teferetcosmetics.com',
                'opening_hours' => 'Lun-Sam: 09:00-19:00',
                'image' => '/assets/images/shops/abidjan.jpg'
            ],
            [
                'id' => 3,
                'name' => 'Boutique Accra',
                'city' => 'Accra',
                'country' => 'Ghana',
                'address' => '78 High Street, Accra',
                'phone' => '+233 30 222 2222',
                'email' => 'accra@teferetcosmetics.com',
                'opening_hours' => 'Lun-Sam: 10:00-18:00',
                'image' => '/assets/images/shops/accra.jpg'
            ]
        ];
        
        // Rendu de la vue avec le layout principal
        $this->render('shops/index', [
            'pageTitle' => 'Nos Boutiques - Teferet Cosmétiques',
            'pageDescription' => 'Retrouvez nos points de vente physiques en Afrique de l\'Ouest.',
            'shops' => $shops
        ]);
    }
    
    /**
     * Détails d'une boutique
     */
    public function show() {
        // Récupération et nettoyage de l'ID via GET (comme fait dans ProductController)
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if (!$id) {
            $this->redirectWithError('/shops', 'Boutique introuvable.');
            return;
        }

        // Rate limiting
        $this->rateLimit('shop_' . $id . '_' . $this->getClientIp(), 60, 300);
        
        // Données simulées (Simulant un getById du Modèle)
        $shopsData = [
            1 => [
                'id' => 1,
                'name' => 'Boutique Douala',
                'address' => '45 Avenue Bourguiba, Dakar, Sénégal',
                'phone' => '+221 338 601 200',
                'email' => 'contact@teferetcosmetics.com',
                'opening_hours' => 'Lun-Sam: 09:00-18:00, Dim: Fermé',
                'website' => 'https://teferetcosmetics.com',
                'description' => 'Notre flagship store au cœur de Dakar. Un espace dédié au bien-être et à la découverte des senteurs.',
                'services' => ['Diagnostic peau', 'Click & Collect', 'Ateliers DIY'],
                'image' => '/assets/images/shops/dakar.jpg',
                'map_url' => 'https://maps.google.com/?q=14.6928,-17.0467'
            ],
            2 => [
                'id' => 2,
                'name' => 'Boutique Yaoundé',
                'address' => '123 Boulevard de la République, Abidjan',
                'phone' => '+225 20 21 22 23',
                'email' => 'contact@teferetcosmetics.com',
                'opening_hours' => 'Lun-Sam: 09:00-19:00, Dim: Fermé',
                'website' => 'https://teferetcosmetics.com',
                'description' => 'Découvrez notre sélection exclusive d\'essences et de savons au cœur du Plateau.',
                'services' => ['Soins visage', 'Personnalisation', 'Livraison express'],
                'image' => '/assets/images/shops/abidjan.jpg',
                'map_url' => 'https://maps.google.com/?q=5.3364,-4.0256'
            ],
            3 => [
                'id' => 3,
                'name' => 'Boutique France',
                'address' => '78 High Street, Accra, Ghana',
                'phone' => '+33 30 222 2222',
                'email' => 'contact@teferetcosmetics.com',
                'opening_hours' => 'Lun-Sam: 10:00-18:00',
                'website' => 'https://teferetcosmetics.com',
                'description' => 'Bienvenue dans notre boutique Accra, véritable temple de la beauté naturelle ghanéenne.',
                'services' => ['Consultations beauté', 'Espace détente'],
                'image' => '/assets/images/shops/accra.jpg',
                'map_url' => 'https://maps.google.com/?q=5.6037,-0.1870'
            ]
        ];
        
        // Vérification si la boutique existe
        if (!isset($shopsData[$id])) {
            // Affichage de la page 404 via le système de rendu
            http_response_code(404);
            $this->render('errors/404', ['pageTitle' => 'Page introuvable']);
            return;
        }
        
        $shop = $shopsData[$id];
        
        // Rendu de la vue détail
        $this->render('shops/index', [
            'pageTitle' => $shop['name'] . ' - Nos Boutiques',
            'pageDescription' => substr($shop['description'], 0, 160),
            'shop' => $shop
        ]);
    }
}
?>