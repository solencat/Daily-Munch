<?php

namespace App\Controller;

use App\Controller\AbstractController;
use App\Repository\FoodRepository;
use Lemmon\Validator\Validator;

class FoodController extends AbstractController
{
    private FoodRepository $foodRepository;

    public function __construct(){
        $this->foodRepository = new FoodRepository();
    }

    //Méthode qui affiche la page de repas
    public function meal(): mixed
    {
        $data = [];

        //redirection vers accueil si non connecté
        if (!isset($_SESSION["user"])) {
            header('Location:/');
        }

        //Tester si le formulaire est soumis
        if (isset($_POST["submit"])) {

            // Validation des données
            $schema = Validator::isAssociative([
                "query" => Validator::isString()
                    ->pipe("trim")
                    ->notempty("Recherche vide")
                    ->required("Pas d'entrée reçu")
                    ->minLength(3, "La recherche doit faire au moins 3 caractères de long")
            ]);

            [$valid, $validatedData, $errors] = $schema->tryValidate($_POST);

            if (!$valid) {
                foreach ($errors as $error) {
                    $data["errors"] = $data["errors"] . $error->getMessage() . PHP_EOL;
                }
            } else {
                $data["suggestions"] = $this->foodRepository->searchFood($validatedData["query"]);
            }

           
        }

        return $this->render('Repas', 'Enregistrer son repas - Food Logging', $data);
    }

    public function search(): void{

        // Vérification que l'utilisateur est connecté
        if (!isset($_SESSION["user"])) {
            header('Location:/');
        }

        // Schéma de validation
        $schema = Validator::isAssociative([
            "query" => Validator::isString()
                ->pipe("trim")
                ->notempty("Recherche vide")
                ->required("Pas d'entrée reçu")
                ->minLength(3, "La recherche doit faire au moins 3 caractères de long")
        ]);

        // Vérification de l'entrée de $_GET par rapport au schéma au dessus
        [$valid, $validatedData, $errors] = $schema->tryValidate($_GET);
        
        // Vérification de la validité de la requête
        if (!$valid) {
            $messages = array_map(
                static fn ($error) => $error->getMessage(),
                $errors
            );

            // Envoi de l'erreur et arrêt
            $this->jsonResponse(["errors" => $messages], 422);
            return;
        }

        $this->jsonResponse([
            "results" => $this->foodRepository->searchFood($validatedData["query"])
        ]);

    }
}
