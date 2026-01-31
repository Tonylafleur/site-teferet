<?php
require_once __DIR__ . '/BaseModel.php';

class Category extends BaseModel {
    
    /**
     * Récupère toutes les catégories
     */
    public function getAll(): array {
        return $this->db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère une catégorie par son ID
     */
    public function getById(int $id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les catégories mises en avant
     * Correction pour HomeController
     */
    public function getFeatured(int $limit = 6): array {
        try {
            // Essaie de récupérer celles marquées 'is_featured'
            $sql = "SELECT * FROM categories WHERE is_featured = 1 LIMIT :limit";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Si aucune catégorie n'est "featured" ou résultat vide, on renvoie les premières par défaut
            if (empty($results)) {
                $sqlFallback = "SELECT * FROM categories LIMIT :limit";
                $stmtFallback = $this->db->prepare($sqlFallback);
                $stmtFallback->bindValue(':limit', $limit, PDO::PARAM_INT);
                $stmtFallback->execute();
                return $stmtFallback->fetchAll(PDO::FETCH_ASSOC);
            }

            return $results;
        } catch (Exception $e) {
            // Fallback de sécurité si la colonne is_featured n'existe pas en BDD
            return $this->db->query("SELECT * FROM categories LIMIT $limit")->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO categories (name, description, slug, image, is_active, created_at) 
                VALUES (:name, :description, :slug, :image, :is_active, NOW())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name' => $data['name'],
            ':description' => $data['description'] ?? '',
            ':slug' => $data['slug'],
            ':image' => $data['image'] ?? null,
            ':is_active' => $data['is_active'] ?? 1
        ]);
    }

    public function update(int $id, array $data): bool {
        $fields = "name = :name, description = :description, is_active = :is_active";
        $params = [
            ':name' => $data['name'],
            ':description' => $data['description'],
            ':is_active' => $data['is_active'],
            ':id' => $id
        ];
        
        if (isset($data['image'])) {
            $fields .= ", image = :image";
            $params[':image'] = $data['image'];
        }

        $sql = "UPDATE categories SET $fields WHERE id = :id";
        return $this->db->prepare($sql)->execute($params);
    }

    public function delete(int $id): bool {
        // Optionnel : Vérifier s'il y a des produits avant de supprimer
        // $count = $this->db->query("SELECT COUNT(*) FROM products WHERE category_id = $id")->fetchColumn();
        // if ($count > 0) return false;

        $sql = "DELETE FROM categories WHERE id = :id";
        return $this->db->prepare($sql)->execute([':id' => $id]);
    }
}
?>