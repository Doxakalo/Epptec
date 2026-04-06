<?php
class Db {
    private $pdo;

    public function __construct() {
        $host = 'db';      
        $dbname = 'epptec';
        $user = 'user';
        $password = 'user123';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        
            PDO::ATTR_EMULATE_PREPARES   => false,                 
        ];

        try {
            $this->pdo = new PDO($dsn, $user, $password, $options);
        } catch (PDOException $e) {
            die("Chyba připojení k DB: " . $e->getMessage());
        }
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function getPdo() {
        return $this->pdo;
    }
}
?>