<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/User.php';

class UserController extends BaseController {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new User();
    }

    /**
     * Page de connexion
     */
    public function login() {
        // Si déjà connecté, rediriger
        if (isset($_SESSION['user'])) {
            $this->redirect('/account');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Validation CSRF
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->redirectWithError('/user/login', 'Session expirée, veuillez réessayer.');
                return;
            }

            // 2. Rate Limiting (Protection Brute Force)
            $ip = $this->getClientIp();
            if (!$this->checkLoginAttempts($ip)) {
                $this->redirectWithError('/user/login', 'Trop de tentatives. Veuillez réessayer dans 15 minutes.');
                return;
            }

            // 3. Récupération des données
            $email = $this->sanitize($_POST['email'] ?? '', 'email');
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            // 4. Authentification via le Modèle
            $result = $this->userModel->authenticateUser($email, $password);

            if ($result['success']) {
                // Réinitialiser les tentatives de connexion
                $this->resetLoginAttempts($ip);

                // Création de la session utilisateur
                $_SESSION['user'] = $result['user'];
                
                // Gestion du "Se souvenir de moi" (Cookie 30 jours)
                if ($remember) {
                    // À implémenter : Token sécurisé en BDD
                    // setcookie('remember_token', $token, time() + (86400 * 30), "/", "", true, true);
                }

                // Redirection après succès
                $redirect = $_POST['redirect'] ?? '/account';
                
                // Si admin, rediriger vers dashboard
                if ($result['user']['role'] === 'admin') {
                    $redirect = '/admin/dashboard';
                }

                $this->redirectWithFlash($redirect, 'Ravi de vous revoir, ' . $result['user']['first_name'] . ' !');
            } else {
                // Échec connexion
                $this->redirectWithError('/user/login', $result['message']);
            }
            return;
        }

        // Affichage du formulaire
        $this->render('user/login', [
            'pageTitle' => 'Connexion - Teferet Cosmétiques',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * Page d'inscription
     */
    public function register() {
        // Si déjà connecté
        if (isset($_SESSION['user'])) {
            $this->redirect('/account');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Sécurité CSRF
            if (!$this->validateCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->redirectWithError('/user/register', 'Erreur de sécurité, veuillez réessayer.');
                return;
            }

            // 2. Nettoyage et Validation des données
            $userData = [
                'first_name' => $this->sanitize($_POST['first_name']),
                'last_name' => $this->sanitize($_POST['last_name']),
                'email' => $this->sanitize($_POST['email'], 'email'),
                'phone' => $this->sanitize($_POST['phone'] ?? ''),
                'password' => $_POST['password'],
                'newsletter' => isset($_POST['newsletter']) ? 1 : 0
            ];

            // Validation simple
            if (empty($userData['first_name']) || empty($userData['last_name'])) {
                $this->redirectWithError('/user/register', 'Nom et Prénom sont obligatoires.');
                return;
            }
            
            if (!$this->validateEmail($userData['email'])) {
                $this->redirectWithError('/user/register', 'Email invalide.');
                return;
            }

            if (strlen($userData['password']) < 6) {
                $this->redirectWithError('/user/register', 'Le mot de passe doit contenir au moins 6 caractères.');
                return;
            }

            if ($userData['password'] !== $_POST['confirm_password']) {
                $this->redirectWithError('/user/register', 'Les mots de passe ne correspondent pas.');
                return;
            }

            // 3. Appel au Modèle
            $result = $this->userModel->createUser($userData);

            if ($result['success']) {
                // Succès ! On connecte automatiquement ou on redirige vers login
                // Ici, redirection vers login avec message
                $this->logSecurityEvent("Nouvel utilisateur inscrit : " . $userData['email']);
                $this->redirectWithFlash('/user/login', $result['message'], 'success');
            } else {
                // Erreur (ex: Email existe déjà)
                $this->redirectWithError('/user/register', $result['message']);
            }
            return;
        }

        // Affichage du formulaire
        $this->render('user/register', [
            'pageTitle' => 'Créer un compte - Teferet Cosmétiques',
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * Déconnexion
     */
    public function logout() {
        // Détruire la session
        session_unset();
        session_destroy();
        
        // Supprimer les cookies de session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Rediriger vers l'accueil (ne peut pas utiliser redirectWithFlash car session détruite)
        header('Location: /');
        exit;
    }
}
?>