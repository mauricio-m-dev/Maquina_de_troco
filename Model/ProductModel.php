<?php

namespace Model;

use Model\Connection;

use PDO;
use PDOException;

class ProductModel
{
    private $db;

    public function __construct()
    {
        $this->db = Connection::getInstance();
    }

    public function createProduct($name, $price)
    {
        try {
            $sql = 'INSERT INTO product (name, price) VALUES (:name, :price)';

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":name", $name, PDO::PARAM_STR);
            $stmt->bindParam(":price", $price, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $error) {
            echo "Erro ao executar o comando " . $error->getMessage();
            return false;
        }
    }

    public function checkProduct($name)
    {
        try {
            $sql = "SELECT * FROM product WHERE name = :name LIMIT 1";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(':name', $name);

            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            echo "Erro ao verificar produto: " . $error->getMessage();
            return false;
        }
    }

    public function getAllProducts()
    {
        try {
            $sql = "SELECT * FROM product";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            echo "Erro ao listar produtos: " . $error->getMessage();
            return []; 
        }
    }
}
