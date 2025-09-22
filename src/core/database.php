<?php
class Database {
    private PDO $pdo;

    public function __construct(array $config) {
        
        $dsn = "mysql:host={$config['db_host']};
                dbname={$config['db_name']};
                charset={$config['db_charset']}";

        $user = $config['db_user'];
        $pass = $config['db_pass'];

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        try {
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (\Throwable $th) {
            throw new \PDOException($th->getMessage(), (int)$th->getCode());    
        }
        
    }

    public function getConnection(): PDO {
        return $this->pdo;
    }
}
?>