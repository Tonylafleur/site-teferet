<?php
require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel {
    
    // =========================================================================
    // AUTHENTIFICATION & CRÉATION (FRONT)
    // =========================================================================

    /**
     * Crée un nouvel utilisateur
     */
    public function createUser(array $userData): array {
        try {
            // 1. Vérifier si l'email existe déjà
            if ($this->emailExists($userData['email'])) {
                return [
                    'success' => false,
                    'message' => 'Un compte avec cet email existe déjà.'
                ];
            }
            
            // 2. Hasher le mot de passe
            $hashedPassword = password_hash($userData['password'], PASSWORD_DEFAULT);
            
            // 3. Insérer l'utilisateur
            $sql = "INSERT INTO users (first_name, last_name, email, password_hash, phone, newsletter, is_active, role, created_at, updated_at) 
                    VALUES (:first_name, :last_name, :email, :password_hash, :phone, :newsletter, 1, 'user', NOW(), NOW())";
            
            $stmt = $this->db->prepare($sql);
            $success = $stmt->execute([
                ':first_name' => $userData['first_name'],
                ':last_name' => $userData['last_name'],
                ':email' => $userData['email'],
                ':password_hash' => $hashedPassword,
                ':phone' => $userData['phone'] ?? null,
                ':newsletter' => $userData['newsletter'] ?? 0
            ]);
            
            if ($success) {
                return [
                    'success' => true,
                    'user_id' => $this->db->lastInsertId(),
                    'message' => 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.'
                ];
            } else {
                return ['success' => false, 'message' => 'Erreur lors de la création du compte.'];
            }
            
        } catch (Exception $e) {
            error_log("Erreur création utilisateur: " . $e->getMessage());
            return ['success' => false, 'message' => 'Une erreur technique est survenue.'];
        }
    }

    public function delete(int $id): bool {
        return $this->db->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    }
    
    /**
     * Authentifie un utilisateur
     */
    public function authenticateUser(string $email, string $password): array {
        try {
            $sql = "SELECT id, first_name, last_name, email, password_hash, role, is_active 
                    FROM users 
                    WHERE email = :email AND is_active = 1";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                return ['success' => false, 'message' => 'Email ou mot de passe incorrect.'];
            }
            
            // Vérifier le mot de passe
            if (!password_verify($password, $user['password_hash'])) {
                return ['success' => false, 'message' => 'Email ou mot de passe incorrect.'];
            }
            
            // Retourner les données utilisateur (sans le mot de passe)
            unset($user['password_hash']);
            
            return [
                'success' => true,
                'user' => $user
            ];
            
        } catch (Exception $e) {
            error_log("Erreur authentification: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erreur lors de l\'authentification.'];
        }
    }

    /**
     * Bascule le statut actif/inactif d'un utilisateur
     */
    public function toggleStatus(int $id): bool {
        // On inverse la valeur actuelle de is_active (NOT is_active)
        $sql = "UPDATE users SET is_active = NOT is_active, updated_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Vérifie si un email existe déjà
     */
    public function emailExists(string $email, ?int $excludeUserId = null): bool {
        $sql = "SELECT id FROM users WHERE email = :email";
        $params = [':email' => $email];
        
        if ($excludeUserId) {
            $sql .= " AND id != :excludeId";
            $params[':excludeId'] = $excludeUserId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * Création d'un utilisateur via l'Administration
     */
    /**
     * Création d'un utilisateur (Adapté à ta structure BDD actuelle)
     */
    public function createFromAdmin(array $data): bool {
        try {
            // Hachage du mot de passe
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

            $isAdmin = ($data['role'] === 'admin') ? 1 : 0;

            $sql = "INSERT INTO users (name, email, password, phone, role, is_active, is_admin, created_at, updated_at) 
                    VALUES (:name, :email, :password, :phone, :role, :is_active, :is_admin, NOW(), NOW())";
            
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([
                ':name'      => $data['name'],     
                ':email'     => $data['email'],
                ':password'  => $hashedPassword,    
                ':phone'     => $data['phone'] ?? null,
                ':role'      => $data['role'] ?? 'user',
                ':is_active' => $data['is_active'] ?? 1,
                ':is_admin'  => $isAdmin            
            ]);
            
        } catch (Exception $e) {
            // En cas d'erreur, on l'affiche pour déboguer si nécessaire
            error_log("Erreur SQL : " . $e->getMessage());
            return false;
        }
    }

    // =========================================================================
    // GESTION PROFIL (FRONT & ADMIN)
    // =========================================================================

    /**
     * Récupère un utilisateur par son ID
     */
    public function getUserById(int $userId) {
        $sql = "SELECT id, first_name, last_name, email, phone, address, city, country, postal_code, 
                       newsletter, is_active, role, created_at 
                FROM users WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Met à jour le profil (Client)
     */
    public function updateUserProfile(int $userId, array $updateData): array {
        try {
            $sql = "UPDATE users SET 
                    first_name = :first_name, 
                    last_name = :last_name, 
                    phone = :phone, 
                    address = :address, 
                    city = :city, 
                    country = :country, 
                    postal_code = :postal_code, 
                    newsletter = :newsletter, 
                    updated_at = NOW() 
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $success = $stmt->execute([
                ':first_name' => $updateData['first_name'],
                ':last_name' => $updateData['last_name'],
                ':phone' => $updateData['phone'] ?? null,
                ':address' => $updateData['address'] ?? null,
                ':city' => $updateData['city'] ?? null,
                ':country' => $updateData['country'] ?? null,
                ':postal_code' => $updateData['postal_code'] ?? null,
                ':newsletter' => $updateData['newsletter'] ?? 0,
                ':id' => $userId
            ]);
            
            return $success 
                ? ['success' => true, 'message' => 'Profil mis à jour.']
                : ['success' => false, 'message' => 'Erreur lors de la mise à jour.'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Met à jour le mot de passe
     */
    public function updatePassword(int $userId, string $newPassword): bool {
        try {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password_hash = :hash, updated_at = NOW() WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':hash' => $hashedPassword,
                ':id' => $userId
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    // =========================================================================
    // ADMINISTRATION
    // =========================================================================

    /**
     * Compte total (Dashboard Admin)
     */
    public function countAll(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    /**
     * Liste les utilisateurs avec pagination et recherche (Admin)
     */
    public function getAllUsers(int $page, int $limit, string $search = ''): array {
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT id, first_name, last_name, email, role, is_active, created_at 
                FROM users WHERE 1=1";
        
        $params = [];
        if (!empty($search)) {
            $sql .= " AND (email LIKE :search OR last_name LIKE :search OR first_name LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        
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
     * Compte total pour pagination (Admin)
     */
    public function getTotalUsersCount(string $search = ''): int {
        $sql = "SELECT COUNT(*) as total FROM users WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (email LIKE :search OR last_name LIKE :search OR first_name LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
    
    /**
     * Met à jour un utilisateur (Admin)
     */
    public function updateUser(int $userId, array $updateData): array {
        try {
            $sql = "UPDATE users SET 
                    first_name = :first_name, 
                    last_name = :last_name, 
                    email = :email, 
                    role = :role, 
                    is_active = :is_active, 
                    updated_at = NOW() 
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $success = $stmt->execute([
                ':first_name' => $updateData['first_name'],
                ':last_name' => $updateData['last_name'],
                ':email' => $updateData['email'],
                ':role' => $updateData['role'],
                ':is_active' => $updateData['is_active'],
                ':id' => $userId
            ]);
            
            return $success 
                ? ['success' => true, 'message' => 'Utilisateur mis à jour.']
                : ['success' => false, 'message' => 'Aucune modification.'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Erreur technique.'];
        }
    }
}
?>