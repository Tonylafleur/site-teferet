<?php
require_once __DIR__ . '/BaseModel.php';

class Product extends BaseModel {

    // =========================================================================
    // SECTION ADMINISTRATION (CRUD & STATS)
    // =========================================================================

    /**
     * Crée un nouveau produit en base de données
     * Utilisé par AdminController::create()
     */
    public function create(array $data): bool {
        // Préparation dynamique de la requête INSERT
        $fields = array_keys($data);
        $placeholders = array_map(fn($f) => ":$f", $fields);
        
        $sql = "INSERT INTO products (" . implode(', ', $fields) . ", created_at) 
                VALUES (" . implode(', ', $placeholders) . ", NOW())";
        
        try {
            $stmt = $this->db->prepare($sql);
            foreach ($data as $key => $value) {
                // On bind chaque valeur (PDO gère les types automatiquement ou on peut forcer si besoin)
                $stmt->bindValue(":$key", $value);
            }
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erreur création produit: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Met à jour un produit existant
     * Utilisé par AdminController::edit()
     */
    public function update(int $id, array $data): bool {
        // Préparation dynamique de la requête UPDATE
        $fields = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
        }
        
        $sql = "UPDATE products SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = :id";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            foreach ($data as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erreur mise à jour produit $id: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Supprime un produit
     * Utilisé par AdminController::delete()
     */
    public function delete(int $id): bool {
        // Suppression physique (Hard Delete) car le contrôleur supprime aussi l'image
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Récupère la liste des produits pour l'admin (avec filtres mais SANS restriction is_active)
     * Utilisé par AdminController::products()
     */
    public function getAllAdmin(int $page, int $limit, string $search = '', ?int $categoryId = null): array {
        $offset = ($page - 1) * $limit;
        
        // On joint la catégorie pour afficher son nom dans le tableau
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (p.name LIKE :search OR p.description LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        if ($categoryId) {
            $sql .= " AND p.category_id = :cat_id";
            $params[':cat_id'] = $categoryId;
        }
        
        $sql .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compte le nombre total de résultats admin (pour la pagination)
     * Utilisé par AdminController::products()
     */
    public function getCountAdmin(string $search = '', ?int $categoryId = null): int {
        $sql = "SELECT COUNT(*) as total FROM products WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (name LIKE :search OR description LIKE :search)";
            $params[':search'] = "%$search%";
        }
        if ($categoryId) {
            $sql .= " AND category_id = :cat";
            $params[':cat'] = $categoryId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($res['total'] ?? 0);
    }

    /**
     * Compte total absolu des produits
     * Utilisé par AdminController::dashboard()
     */
    public function countAll(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }

    /**
     * Récupère la liste des essences uniques pour l'autocomplétion
     * Utilisé par AdminController::create() et edit()
     */
    public function getDistinctEssences(): array {
        // Vérifie si la colonne essence existe, sinon retourne vide pour éviter le crash
        try {
            $sql = "SELECT DISTINCT essence FROM products WHERE essence IS NOT NULL AND essence != '' ORDER BY essence ASC";
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    // =========================================================================
    // SECTION FRONT-END (SITE PUBLIC)
    // =========================================================================

    /**
     * Récupère un produit par son ID
     * Utilisé par Front & Admin
     */
    public function getById(int $id) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les produits actifs pour la boutique (Front)
     */
    public function getAllActive(int $page, int $limit, string $search = '', ?int $categoryId = null, string $sort = 'name', string $order = 'asc'): array {
        $offset = ($page - 1) * $limit;
        $params = [];
        
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.is_active = 1";

        if (!empty($search)) {
            $sql .= " AND (p.name LIKE :search OR p.description LIKE :search)";
            $params[':search'] = "%$search%";
        }

        if (!empty($categoryId)) {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        // Whitelist pour le tri
        $allowedSorts = ['name', 'price', 'created_at'];
        $allowedOrders = ['asc', 'desc'];
        if (!in_array($sort, $allowedSorts)) $sort = 'name';
        if (!in_array($order, $allowedOrders)) $order = 'asc';

        $sql .= " ORDER BY p.$sort $order LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) $stmt->bindValue($key, $value);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compte pour la pagination Front
     */
    public function getActiveCount(string $search = '', ?int $categoryId = null): int {
        $sql = "SELECT COUNT(*) as total FROM products WHERE is_active = 1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (name LIKE :search OR description LIKE :search)";
            $params[':search'] = "%$search%";
        }
        if (!empty($categoryId)) {
            $sql .= " AND category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
    }

    /**
     * Récupère les produits mis en avant (Featured)
     * Utilisé par HomeController
     */
    public function getFeatured(int $limit = 8): array {
        $sql = "SELECT * FROM products WHERE is_active = 1 AND is_featured = 1 ORDER BY created_at DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les nouveautés
     * Utilisé par HomeController
     */
    public function getNewest(int $limit = 4): array {
        $sql = "SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère des produits similaires
     */
    public function getRelated(int $currentId, int $categoryId, int $limit = 4): array {
        $sql = "SELECT * FROM products 
                WHERE category_id = :category_id 
                AND id != :current_id 
                AND is_active = 1 
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':current_id', $currentId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les produits populaires (Simulé par prix ou vues)
     * Correction pour HomeController
     */
    public function getPopular(int $limit = 4): array {
        // On sélectionne les produits actifs. 
        // Idéalement triés par nombre de vues ou ventes. Ici on trie par prix pour l'exemple.
        $sql = "SELECT * FROM products WHERE is_active = 1 ORDER BY price DESC LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compte les produits en rupture de stock (<= 0)
     */
    public function countOutOfStock(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM products WHERE stock <= 0")->fetchColumn();
    }

    /**
     * Récupère les produits avec un stock faible ou nul (limité)
     */
    public function getLowStock(int $limit = 5): array {
        // Récupère les produits avec stock < 5 par exemple
        $sql = "SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Produits les plus vendus (Top 5)
     */
    public function getBestSellers(int $limit = 5): array {
        // Jointure avec order_items pour compter les ventes
        $sql = "SELECT p.name, SUM(oi.quantity) as total_sold 
                FROM products p
                JOIN order_items oi ON p.id = oi.product_id
                GROUP BY p.id, p.name 
                ORDER BY total_sold DESC 
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>