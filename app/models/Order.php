<?php
require_once __DIR__ . '/BaseModel.php';

class Order extends BaseModel {
    
    // =========================================================================
    // MÉTHODES POUR L'ADMINISTRATION (Requises par AdminController)
    // =========================================================================

    /**
     * Compte toutes les commandes
     */
    public function countAll(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }

    /**
     * Récupère les commandes récentes (Dashboard)
     */
    public function getRecent(int $limit = 5): array {
        $sql = "SELECT o.*, u.first_name, u.last_name 
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                ORDER BY o.created_at DESC 
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compte les commandes par statut (ex: 'pending')
     */
    public function countByStatus(string $status): int {
        $sql = "SELECT COUNT(*) FROM orders WHERE status = :status";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':status' => $status]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Récupère la liste des commandes avec pagination et filtre (Page Orders)
     */
    public function getAllOrders(int $page, int $limit, string $status = ''): array {
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT o.*, u.first_name, u.last_name, u.email,
                COUNT(oi.id) as items_count,
                SUM(oi.quantity * oi.unit_price) as total_amount
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                LEFT JOIN order_items oi ON o.id = oi.order_id
                WHERE 1=1";
        
        $params = [];
        if (!empty($status)) {
            $sql .= " AND o.status = :status";
            $params[':status'] = $status;
        }
        
        $sql .= " GROUP BY o.id ORDER BY o.created_at DESC LIMIT :limit OFFSET :offset";
        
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
     * Compte total pour la pagination admin
     */
    public function getTotalOrdersCount(string $status = ''): int {
        $sql = "SELECT COUNT(*) FROM orders WHERE 1=1";
        $params = [];
        if (!empty($status)) {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Récupère une commande par ID (Détails Admin & Front)
     */
    public function getOrderById(int $id) {
        $sql = "SELECT o.*, 
                u.first_name, u.last_name, u.email, u.phone,
                COUNT(oi.id) as items_count
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                LEFT JOIN order_items oi ON o.id = oi.order_id
                WHERE o.id = :id
                GROUP BY o.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les articles d'une commande
     */
    public function getOrderItems(int $orderId): array {
        $sql = "SELECT oi.*, p.name, p.image 
                FROM order_items oi
                LEFT JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Met à jour le statut d'une commande
     */
    public function updateOrderStatus(int $orderId, string $status): array {
        $allowedStatuses = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
        
        if (!in_array($status, $allowedStatuses)) {
            return ['success' => false, 'message' => 'Statut invalide'];
        }

        try {
            $sql = "UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $success = $stmt->execute([
                ':status' => $status,
                ':id' => $orderId
            ]);
            
            return $success 
                ? ['success' => true] 
                : ['success' => false, 'message' => 'Erreur SQL lors de la mise à jour'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // =========================================================================
    // MÉTHODES CLIENT (Création, Historique)
    // =========================================================================

    /**
     * Crée une nouvelle commande (Avec Transaction et Gestion de Stock)
     */
    public function create(array $orderData, array $cartItems): array {
        try {
            // 1. Démarrer la transaction
            $this->db->beginTransaction();
            
            // 2. Calculer le total (Sécurité côté serveur)
            $total = 0;
            foreach ($cartItems as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            
            // 3. Insérer la commande
            $sqlOrder = "INSERT INTO orders (user_id, order_number, total_amount, status, shipping_address, payment_method, payment_status, notes, created_at, updated_at) 
                         VALUES (:user_id, :order_number, :total_amount, 'pending', :shipping_address, :payment_method, 'pending', :notes, NOW(), NOW())";
            
            $stmtOrder = $this->db->prepare($sqlOrder);
            $stmtOrder->execute([
                ':user_id' => $orderData['user_id'],
                ':order_number' => $this->generateOrderNumber(),
                ':total_amount' => $total,
                ':shipping_address' => json_encode($orderData['shipping_address']),
                ':payment_method' => $orderData['payment_method'],
                ':notes' => $orderData['notes'] ?? ''
            ]);
            
            $orderId = $this->db->lastInsertId();
            
            if (!$orderId) {
                throw new Exception("Impossible de créer la commande.");
            }
            
            // 4. Insérer les articles et mettre à jour le stock
            $sqlItem = "INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, total_price) 
                        VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, :total_price)";
            
            $sqlUpdateStock = "UPDATE products SET stock = stock - :qty WHERE id = :pid AND stock >= :qty";
            
            $stmtItem = $this->db->prepare($sqlItem);
            $stmtStock = $this->db->prepare($sqlUpdateStock);
            
            foreach ($cartItems as $item) {
                // Insertion ligne commande
                $stmtItem->execute([
                    ':order_id' => $orderId,
                    ':product_id' => $item['product_id'],
                    ':product_name' => $item['name'],
                    ':unit_price' => $item['price'],
                    ':quantity' => $item['quantity'],
                    ':total_price' => $item['price'] * $item['quantity']
                ]);
                
                // Mise à jour stock
                $stockUpdated = $stmtStock->execute([
                    ':qty' => $item['quantity'],
                    ':pid' => $item['product_id']
                ]);
                
                if ($stmtStock->rowCount() === 0) {
                    throw new Exception("Stock insuffisant pour le produit: " . $item['name']);
                }
            }
            
            // 5. Valider la transaction
            $this->db->commit();
            
            return [
                'success' => true, 
                'order_id' => $orderId, 
                'message' => 'Commande créée avec succès'
            ];
            
        } catch (Exception $e) {
            // En cas d'erreur, on annule tout
            $this->db->rollBack();
            error_log("Erreur création commande: " . $e->getMessage());
            return [
                'success' => false, 
                'message' => 'Erreur: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Récupère les commandes d'un utilisateur spécifique (Espace Client)
     */
    public function getOrdersByUser(int $userId, ?int $limit = null): array {
        $sql = "SELECT o.*, COUNT(oi.id) as items_count, SUM(oi.quantity * oi.unit_price) as total_amount
                FROM orders o
                LEFT JOIN order_items oi ON o.id = oi.order_id
                WHERE o.user_id = :uid
                GROUP BY o.id
                ORDER BY o.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        if ($limit) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Génère un numéro de commande unique
     */
    private function generateOrderNumber(): string {
        return 'CMD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }

    /**
     * Calcule le chiffre d'affaires total (Commandes non annulées)
     */
    public function getTotalRevenue(): float {
        $sql = "SELECT SUM(total_amount) FROM orders WHERE status != 'cancelled'";
        return (float) $this->db->query($sql)->fetchColumn();
    }

    /**
     * Revenus par mois (pour graphique)
     */
    public function getMonthlyRevenue(int $months = 6): array {
        // Cette requête groupe par mois et somme le total
        $sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as total 
                FROM orders 
                WHERE status != 'cancelled' 
                AND created_at >= DATE_SUB(NOW(), INTERVAL :months MONTH)
                GROUP BY month 
                ORDER BY month ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':months', $months, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>