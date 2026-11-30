<?php

namespace App\Controller;

use App\Controller\AbstractController;

class FoodController extends AbstractController
{
    //Méthode qui affiche la page d'accueil
    public function meal(): mixed
    {
        return $this->render('Repas', 'Enregistrer son repas - Food Logging');
    }
}
