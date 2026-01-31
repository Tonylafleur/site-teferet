<?php
require_once __DIR__ . '/BaseController.php';

/**
 * BlogController - Gestion du blog et articles
 */
class BlogController extends BaseController {
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Liste des articles du blog
     */
    public function index($page = 1) {
        // Rate limiting
        $this->rateLimit('blog_' . $this->getClientIp(), 60, 300);
        
        $page = max(1, intval($page));
        $articlesPerPage = 9;
        
        // Données des articles (demo)
        $allArticles = [
            [
                'id' => 1,
                'title' => 'Les Bienfaits du Savon Naturel pour la Peau',
                'slug' => 'bienfaits-savon-naturel',
                'excerpt' => 'Découvrez comment les savons naturels de Teferet transforment votre peau...',
                'content' => 'Les savons naturels de Teferet offrent une alternative douce et efficace aux savons commerciaux. Richesse en hydratation, respect de la peau...',
                'author' => 'Aminata Diallo',
                'date' => '2025-01-15',
                'category' => 'Beauté',
                'image' => '/assets/images/blog/article1.jpg',
                'reading_time' => '5 min'
            ],
            [
                'id' => 2,
                'title' => 'Guide Complet des Essences Africaines',
                'slug' => 'guide-essences-africaines',
                'excerpt' => 'Tout ce que vous devez savoir sur les essences utilisées dans nos produits...',
                'content' => 'Les essences africaines sont le cœur de notre collection. Elles proviennent...',
                'author' => 'Kofi Mensah',
                'date' => '2025-01-10',
                'category' => 'Ingrédients',
                'image' => '/assets/images/blog/article2.jpg',
                'reading_time' => '8 min'
            ],
            [
                'id' => 3,
                'title' => 'Routine Beauté Naturelle: 7 Étapes Simples',
                'slug' => 'routine-beaute-naturelle',
                'excerpt' => 'Comment créer une routine de beauté simple et efficace avec des produits naturels...',
                'content' => 'Une bonne routine de beauté commence par des soins naturels. Voici 7 étapes...',
                'author' => 'Mariam Thiam',
                'date' => '2025-01-05',
                'category' => 'Bien-être',
                'image' => '/assets/images/blog/article3.jpg',
                'reading_time' => '6 min'
            ],
            [
                'id' => 4,
                'title' => 'Savons Bio vs Savons Conventionnels',
                'slug' => 'savons-bio-vs-conventionnels',
                'excerpt' => 'Quelle est la difference reelle? Etude comparative...',
                'content' => 'La difference entre les savons biologiques et conventionnels est plus profonde...',
                'author' => 'Dr. Aya Mensah',
                'date' => '2024-12-28',
                'category' => 'Education',
                'image' => '/assets/images/blog/article4.jpg',
                'reading_time' => '7 min'
            ],
            [
                'id' => 5,
                'title' => 'Tendances Beauty 2025: Le Retour au Naturel',
                'slug' => 'tendances-beauty-2025',
                'excerpt' => 'Les tendances beauté de cette année mettent l\'accent sur le naturel...',
                'content' => '2025 est l\'année du minimalisme beauté et du retour au naturel. Les marques...',
                'author' => 'Sonia Traore',
                'date' => '2024-12-20',
                'category' => 'Tendances',
                'image' => '/assets/images/blog/article5.jpg',
                'reading_time' => '5 min'
            ],
            [
                'id' => 6,
                'title' => 'Interview: Notre Maître Savonnier',
                'slug' => 'interview-maitre-savonnier',
                'excerpt' => 'Rencontre avec Amadou, notre artisan savonnier depuis 20 ans...',
                'content' => 'Amadou raconte comment il a découvert l\'art du savonnage naturel...',
                'author' => 'Journal Teferet',
                'date' => '2024-12-15',
                'category' => 'Histoire',
                'image' => '/assets/images/blog/article6.jpg',
                'reading_time' => '10 min'
            ]
        ];
        
        // Pagination
        $totalArticles = count($allArticles);
        $totalPages = ceil($totalArticles / $articlesPerPage);
        $startIndex = ($page - 1) * $articlesPerPage;
        $articles = array_slice($allArticles, $startIndex, $articlesPerPage);
        
        $pageTitle = 'Blog - Teferet Cosmétiques';
        $pageDescription = 'Conseils, astuces et articles sur les cosmétiques naturels et la beauté';
        
        require_once __DIR__ . '/../views/blog/index.php';
    }
    
    /**
     * Article unique du blog
     */
    public function show($slug) {
        $slug = $this->sanitize($slug, 'string');
        
        // Rate limiting
        $this->rateLimit('blog_article_' . $this->getClientIp(), 60, 300);
        
        // Données des articles (demo)
        $articles = [
            'bienfaits-savon-naturel' => [
                'id' => 1,
                'title' => 'Les Bienfaits du Savon Naturel pour la Peau',
                'slug' => 'bienfaits-savon-naturel',
                'author' => 'Aminata Diallo',
                'date' => '2025-01-15',
                'category' => 'Beauté',
                'image' => '/assets/images/blog/article1.jpg',
                'reading_time' => '5 min',
                'content' => '<h2>Introduction</h2>
<p>Les savons naturels offrent une alternative douce et efficace aux savons commerciaux. Ils sont fabriqués sans produits chimiques agressifs et respectent l\'équilibre naturel de votre peau.</p>

<h2>Hydratation Profonde</h2>
<p>Grâce à leurs ingrédients naturels, nos savons hydratent votre peau en profondeur tout en la nettoyant efficacement.</p>

<h2>Bienfaits Spécifiques</h2>
<ul>
<li>Réduction des irritations</li>
<li>Protection du pH naturel</li>
<li>Effet anti-inflammatoire</li>
<li>Douceur et souplesse</li>
</ul>',
                'tags' => ['Peau', 'Savon', 'Naturel', 'Beauté']
            ],
            'guide-essences-africaines' => [
                'id' => 2,
                'title' => 'Guide Complet des Essences Africaines',
                'slug' => 'guide-essences-africaines',
                'author' => 'Kofi Mensah',
                'date' => '2025-01-10',
                'category' => 'Ingrédients',
                'image' => '/assets/images/blog/article2.jpg',
                'reading_time' => '8 min',
                'content' => '<h2>Les Essences Africaines</h2>
<p>Les essences africaines sont le cœur de notre collection. Elles proviennent de plantes et d\'arbres millénaires d\'Afrique de l\'Ouest.</p>

<h2>Shea</h2>
<p>Le beurre de Shea est un ingrédient précieux pour l\'hydratation et la régénération de la peau.</p>

<h2>Karité</h2>
<p>L\'essence de Karité offre protection et nutrition aux peaux sensibles.</p>',
                'tags' => ['Essences', 'Afrique', 'Ingrédients', 'Naturel']
            ]
        ];
        
        if (!isset($articles[$slug])) {
            http_response_code(404);
            require_once __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        $article = $articles[$slug];
        $pageTitle = $article['title'] . ' - Teferet Cosmétiques';
        $pageDescription = substr(strip_tags($article['content']), 0, 160);
        
        require_once __DIR__ . '/../views/blog/show.php';
    }
    
    protected function sanitize($data, $type = 'string') {
        switch ($type) {
            case 'int':
                return intval($data);
            case 'string':
            default:
                return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        }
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
