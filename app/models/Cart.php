<?php
require_once __DIR__ . '/BaseModel.php';

class Cart extends BaseModel {
    // La table n'est pas "cart_items" en BDD (nous ne l'avons pas créée dans Database.php)
    // Nous allons utiliser une table "cart_sessions" pour les invités, 
    // ou simplement utiliser $_SESSION pour les invités et "order_items" pour les commandes.
    // Cependant, pour respecter ta logique "Panier Persistant", je vais utiliser la table 
    // `cart_items` que tu sembles vouloir utiliser.
    // ⚠️ NOTE : Si la table 'cart_items' n'existe pas dans ta BDD, tu devras l'ajouter.
    // Sinon, je vais coder une version hybride qui fonctionne sans table SQL dédiée pour le panier (Session uniquement + Table Session)
    // ce qui est plus simple et standard pour un petit e-commerce.

    // ==> OPTION CHOISIE : Gestion Session (Invités) + Table 'cart_items' (Connectés)
    // Je vais assumer que tu vas ajouter la table `cart_items` ci-dessous dans ta BDD.

    /*
     * SQL à exécuter pour que ce modèle fonctionne :
     * CREATE TABLE IF NOT EXISTS cart_items (
     *    id INT AUTO_INCREMENT PRIMARY KEY,
     *    user_id INT NOT NULL,
     *    product_id INT NOT NULL,
     *    quantity INT NOT NULL DEFAULT 1,
     *    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
     *    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
     *    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
     *    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
     *    UNIQUE KEY user_product (user_id, product_id)
     * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
     */
    
    public function __construct() {
        parent::__construct();
        
        // Démarrage sécurisé de la session si pas déjà fait
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /**
     * Ajoute un produit au panier
     */
    public function addToCart(int $productId, int $quantity = 1): array {
        try {
            // Vérification si connecté 
            if (isset($_SESSION['user']['id'])) {
                $userId = $_SESSION['user']['id'];
                
                // Vérifier si l'article existe déjà dans le panier
                $sqlCheck = "SELECT id, quantity FROM cart_items WHERE user_id = :uid AND product_id = :pid";
                $stmtCheck = $this->db->prepare($sqlCheck);
                $stmtCheck->execute([':uid' => $userId, ':pid' => $productId]);
                $existing = $stmtCheck->fetch(PDO::FETCH_ASSOC);

                if ($existing) {
                    
                    $sqlUpdate = "UPDATE cart_items SET quantity = quantity + :qty, updated_at = NOW() WHERE id = :id";
                    $this->db->prepare($sqlUpdate)->execute([':qty' => $quantity, ':id' => $existing['id']]);
                } else {
                   
                    $sqlInsert = "INSERT INTO cart_items (user_id, product_id, quantity, created_at, updated_at) VALUES (:uid, :pid, :qty, NOW(), NOW())";
                    $this->db->prepare($sqlInsert)->execute([':uid' => $userId, ':pid' => $productId, ':qty' => $quantity]);
                }

                return ['success' => true, 'message' => 'Produit ajouté au panier (Sauvegardé)'];

            } else {
                // Gestion Session (Invité)
                if (isset($_SESSION['cart'][$productId])) {
                    $_SESSION['cart'][$productId]['quantity'] += $quantity;
                } else {
                    $_SESSION['cart'][$productId] = [
                        'product_id' => $productId,
                        'quantity' => $quantity
                    ];
                }
                return ['success' => true, 'message' => 'Produit ajouté au panier'];
            }

        } catch (Exception $e) {
            error_log("Erreur ajout panier: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur technique.'];
        }
    }

    /**
     * Récupère le contenu du panier
     */
    public function getCart(): array {
        $items = [];

        if (isset($_SESSION['user']['id'])) {
            // Utilisateur connecté : DB
            $userId = $_SESSION['user']['id'];
            $sql = "SELECT ci.product_id, ci.quantity, p.name, p.price, p.image, p.stock 
                    FROM cart_items ci
                    JOIN products p ON ci.product_id = p.id
                    WHERE ci.user_id = :uid AND p.is_active = 1";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':uid' => $userId]);
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            // Utilisateur invité : Session
            if (!empty($_SESSION['cart'])) {
                $ids = array_keys($_SESSION['cart']);
                // Astuce pour créer des placeholders PDO (?,?,?)
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                
                $sql = "SELECT id as product_id, name, price, image, stock FROM products WHERE id IN ($placeholders) AND is_active = 1";
                $stmt = $this->db->prepare($sql);
                $stmt->execute($ids); // On passe le tableau d'IDs
                
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // On merge les infos produits avec les quantités en session
                foreach ($products as $p) {
                    $p['quantity'] = $_SESSION['cart'][$p['product_id']]['quantity'];
                    $items[] = $p;
                }
            }
        }

        return $items;
    }

    /**
     * Met à jour la quantité
     */
    public function updateQuantity(int $productId, int $quantity): bool {
        if ($quantity <= 0) return $this->removeFromCart($productId);

        if (isset($_SESSION['user']['id'])) {
            $userId = $_SESSION['user']['id'];
            $sql = "UPDATE cart_items SET quantity = :qty, updated_at = NOW() WHERE user_id = :uid AND product_id = :pid";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':qty' => $quantity, ':uid' => $userId, ':pid' => $productId]);
        } else {
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] = $quantity;
                return true;
            }
        }
        return false;
    }

    /**
     * Supprime un article
     */
    public function removeFromCart(int $productId): bool {
        if (isset($_SESSION['user']['id'])) {
            $userId = $_SESSION['user']['id'];
            $sql = "DELETE FROM cart_items WHERE user_id = :uid AND product_id = :pid";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':uid' => $userId, ':pid' => $productId]);
        } else {
            if (isset($_SESSION['cart'][$productId])) {
                unset($_SESSION['cart'][$productId]);
                return true;
            }
        }
        return false;
    }

    /**
     * Vide le panier complet
     */
    public function clear(): bool {
        if (isset($_SESSION['user']['id'])) {
            $userId = $_SESSION['user']['id'];
            $sql = "DELETE FROM cart_items WHERE user_id = :uid";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':uid' => $userId]);
        } else {
            $_SESSION['cart'] = [];
            return true;
        }
    }

    /**
     * Calcule le total (Helper)
     */
    public function getTotal(): float {
        $items = $this->getCart();
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    /**
     * Transfère le panier session vers DB après connexion
     */
    public function transferSessionToUser(int $userId): void {
        if (empty($_SESSION['cart'])) return;

        foreach ($_SESSION['cart'] as $pid => $data) {          
            // Check existance
            $sqlCheck = "SELECT id, quantity FROM cart_items WHERE user_id = :uid AND product_id = :pid";
            $stmtCheck = $this->db->prepare($sqlCheck);
            $stmtCheck->execute([':uid' => $userId, ':pid' => $pid]);
            $existing = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                $sqlUpdate = "UPDATE cart_items SET quantity = quantity + :qty WHERE id = :id";
                $this->db->prepare($sqlUpdate)->execute([':qty' => $data['quantity'], ':id' => $existing['id']]);
            } else {
                $sqlInsert = "INSERT INTO cart_items (user_id, product_id, quantity, created_at, updated_at) VALUES (:uid, :pid, :qty, NOW(), NOW())";
                $this->db->prepare($sqlInsert)->execute([':uid' => $userId, ':pid' => $pid, ':qty' => $data['quantity']]);
            }
        }
        
        // On vide la session après transfert
        $_SESSION['cart'] = [];
    }
}
?>