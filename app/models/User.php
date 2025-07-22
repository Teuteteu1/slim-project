<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class User{
    private PDO $pdo;
    private string $table;
    
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->table = 'users';
        
    }

    public function all(){
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->pdo->prepare($sql);
        if($stmt->execute()){
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }else {
            throw new \Exception("Erro na execução");
        };

    }
    
    public function findBy(string $column, string $value){
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = ?";
        $stmt = $this->pdo->prepare($sql);
        if($stmt->execute([$value])){
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }else {
            throw new \Exception("Erro na execução");
        };
            
    }

    public function find(int $id){
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        if($stmt->execute([$id])){
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }else {
            throw new \Exception("Erro na execução");
        };
            
    }

    public function create(array $data){
        $fields = array_keys($data);
        // Columns são os fields só que no formato para inserção no comando SQL
        $columns = implode(', ' ,$fields);
        $values = array_values($data);
        $placeholders = implode(', ', array_fill(0, count($fields), '?'));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->pdo->prepare($sql);
        if($stmt->execute($values)){
            return $this->pdo->lastInsertId();
        }else {
            throw new \Exception("Erro na execução");
        }
        
    }

    public function update(int $id, array $data){
        $fields = array_keys($data);    
        $values  = array_values($data);
        $columns = implode(',', array_map(fn($field) => $field . ' = ?', $fields));
        $sql = "UPDATE {$this->table} SET {$columns} WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        // Reatribuição de values
        $values = array_merge($values, [$id]);
        if($stmt->execute($values)){
            return true;
        } else{
            throw new \Exception("Erro na execução");
        }

    }

    public function delete(int $id){
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        if($stmt->execute([$id])){
            return true;
        } else{
            throw new \Exception("Erro na execução");            
        }
    }
}   