<?php

namespace App\Repository;

use App\Entity\Food;
use App\Database\Mysql;
use PDOException;

class FoodRepository{

//Attribut
    private \PDO $connexion;

    public function __construct()
    {
        $this->connexion = Mysql::connectBdd();
    }

    public function findByName(string $name): ?Food{

        try{
            // Requête
            $sql = "SELECT food(code, name, kcal_100g) FROM food f WHERE f.name = ?";

            // Préparation de la requête
            $stmt = $this->connexion->prepare($sql);

            // Bind de la value
            $stmt->bindValue(1, $name, \PDO::PARAM_STR);

            // Exécution de la requête
            $stmt->execute();

            // Récupération des données
            $data = $stmt->fetch(\PDO::FETCH_ASSOC);

            if($data){
                $food = new Food(
                    $data["code"],
                    $data["name"],
                    $data["kcal_100g"]
                );
                return $food;
            }

        } catch (PDOException $e){
            echo $e->getMessage();
        }
        return $food ?? null;
    }

    public function searchFood(string $query): array{

        try{
            // Requête
            $sql = "SELECT f.code, f.name, f.kcal_100g FROM food f
                WHERE f.name LIKE ?
                ORDER BY f.name
                LIMIT 5";
            
            // Préparation de la requête
            $stmt = $this->connexion->prepare($sql);

            // Bind de la value
            $stmt->bindValue(1, "%$query%", \PDO::PARAM_STR);

            // Execution de la requête
            $stmt->execute();

            // Récupération des données
            $data = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            if($data){
                return $data;
            }

        } catch (\PDOException $e){
            echo $e->getMessage();
        }
        return $data ?? [];
    }


}