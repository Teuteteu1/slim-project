<?php

    declare(strict_types=1);

    namespace App\Database;

    use PDO;



    class Connection{
        private $host;
        private $db;
        private $user;
        private $pass;
        private $charset;

        public function __CONSTRUCT(){
            $this->host    = $_ENV['DB_HOST']; 
            $this->db      = $_ENV['DB_NAME'];    
            $this->user    = $_ENV['DB_USER'];
            $this->pass    = $_ENV['DB_PASS'];
            $this->charset = 'utf8mb4';
        }

        public function getConnection(): PDO{
            $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
             $options = [
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch padrão como array associativo
                PDO::ATTR_EMULATE_PREPARES   => false,                  // usar prepared statements nativos
            ];
                $pdo = new PDO($dsn, $this->user, $this->pass, $options);
                return $pdo;
        }

        public function testConnection(PDO $pdo){
            $sql = "SELECT 1";
            $result = $pdo->query($sql);
            return $result;
        }
}