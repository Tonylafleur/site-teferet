<?php
/**
 * Configuration de la base de données
 * Utilise le pattern Singleton pour une seule instance de connexion
 */

class Database {
    private static $instance = null;
    private $pdo;
    private $host;
    private $dbname;
    private $username;
    private $password;
    private $charset;
    
    private function __construct() {
        $this->loadConfig();
        $this->connect();
    }
    
    /**
     * Charger la configuration depuis les variables d'environnement ou un fichier de config
     */
    private function loadConfig() {
        // Configuration pour différents environnements
        $environment = getenv('APP_ENV') ?: 'development';
        
        switch ($environment) {
            case 'production':
                $this->host = getenv('DB_HOST') ?: 'localhost';
                $this->dbname = getenv('DB_NAME') ?: 'teferet_prod';
                $this->username = getenv('DB_USER') ?: 'teferet_user';
                $this->password = getenv('DB_PASS') ?: 'secure_password';
                $this->charset = 'utf8mb4';
                break;
                
            case 'testing':
                $this->host = getenv('DB_TEST_HOST') ?: 'localhost';
                $this->dbname = getenv('DB_TEST_NAME') ?: 'teferet_test';
                $this->username = getenv('DB_TEST_USER') ?: 'test_user';
                $this->password = getenv('DB_TEST_PASS') ?: 'test_password';
                $this->charset = 'utf8mb4';
                break;
                
            case 'development':
            default:
                $this->host = getenv('DB_HOST') ?: 'localhost';
                $this->dbname = getenv('DB_NAME') ?: 'teferet_dev';
                $this->username = getenv('DB_USER') ?: 'root';
                $this->password = getenv('DB_PASS') ?: '';
                $this->charset = 'utf8mb4';
                break;
        }
    }
    
    /**
     Établir la connexion PDO
     */
    private function connect() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                PDO::MYSQL_ATTR_SSL_CA       => getenv('MYSQL_SSL_CA') ?: null,
                PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false
            ];
            
            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch (PDOException $e) {
            // Journalisation de l'erreur
            error_log("Database Connection Error: " . $e->getMessage());
            
            // Message générique en production
            if (getenv('APP_ENV') === 'production') {
                die("Erreur de connexion à la base de données. Veuillez réessayer plus tard.");
            } else {
                die("Erreur de connexion à la base de données: " . $e->getMessage());
            }
        }
    }
    
    /**
     * Obtenir l'instance unique de la base de données
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    /**
     * Obtenir l'objet PDO
     */
    public function getConnection() {
        return $this->pdo;
    }
    
    /**
     * Démarrer une transaction
     */
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }
    
    /**
     * Valider une transaction
     */
    public function commit() {
        return $this->pdo->commit();
    }
    
    /**
     * Annuler une transaction
     */
    public function rollBack() {
        return $this->pdo->rollBack();
    }
    
    /**
     * Exécuter une requête avec gestion des erreurs
     */
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage() . " - SQL: " . $sql);
            throw $e;
        }
    }
    
    /**
     * Récupérer une seule ligne
     */
    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }
    
    /**
     * Récupérer toutes les lignes
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer une valeur unique
     */
    public function fetchColumn($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchColumn();
    }
    
    /**
     * Insérer une ligne et retourner l'ID
     */
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $this->query($sql, $data);
        
        return $this->pdo->lastInsertId();
    }
    
    /**
     * Mettre à jour des lignes
     */
    public function update($table, $data, $where, $whereParams = []) {
        $setParts = [];
        foreach (array_keys($data) as $column) {
            $setParts[] = "$column = :$column";
        }
        $setClause = implode(', ', $setParts);
        
        $sql = "UPDATE $table SET $setClause WHERE $where";
        $params = array_merge($data, $whereParams);
        
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }
    
    /**
     * Supprimer des lignes
     */
    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM $table WHERE $where";
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }
    
    /**
     * Vérifier si une table existe
     */
    public function tableExists($tableName) {
        $sql = "SHOW TABLES LIKE ?";
        $result = $this->fetch($sql, [$tableName]);
        return !empty($result);
    }
    
    /**
     * Fermer la connexion
     */
    public function close() {
        $this->pdo = null;
        self::$instance = null;
    }
    
    /**
     * Éviter la clonage
     */
    private function __clone() {}
    
    /**
     * Éviter la désérialisation
     */
    public function __wakeup() {}
}

// Fonction helper pour faciliter l'accès à la base de données
function db() {
    return Database::getInstance();
}

// Test de connexion automatique en développement
if (getenv('APP_ENV') === 'development' && php_sapi_name() !== 'cli') {
    try {
        $db = Database::getInstance();
        $db->getConnection();
    } catch (Exception $e) {
        error_log("Database connection test failed: " . $e->getMessage());
    }
}
?>