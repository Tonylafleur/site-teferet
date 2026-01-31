<?php

class BaseModel {
    /**
     * @var PDO L'instance de connexion à la base de données
     * "protected" signifie que les classes enfants (Product, Category) peuvent l'utiliser
     */
    protected $db;

    // Instance statique pour éviter de se reconnecter à chaque new Model()
    private static $connection = null;

    public function __construct() {
        // Configuration de la base de données
        $host = 'localhost';
        $dbName = 'teferet_cosmetiques'; 
        $user = 'admin321';                
        $password = 'admin321';                
        $charset = 'utf8mb4';

        if (self::$connection === null) {
            $dsn = "mysql:host=$host;dbname=$dbName;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
                PDO::ATTR_EMULATE_PREPARES   => false,                  
            ];

            try {
                self::$connection = new PDO($dsn, $user, $password, $options);
            } catch (\PDOException $e) {
                // En production, on log l'erreur et on affiche un message générique
                // Pour le dév, on affiche l'erreur :
                throw new \PDOException($e->getMessage(), (int)$e->getCode());
            }
        }

        // On assigne la connexion statique à la propriété de l'instance
        $this->db = self::$connection;
    }
}
?>