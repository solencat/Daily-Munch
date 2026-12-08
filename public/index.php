<?php
include '../vendor/autoload.php';

session_start();

// Récupération de l'URL
$url = parse_url($_SERVER["REQUEST_URI"]);

// Extraction du path
$path = isset($url["path"]) ? $url["path"] : "/";

// Importation des variables d'environnement 
$dotenv = Dotenv\Dotenv::createImmutable('../');
$dotenv->load();

// Importation des Controller
use App\Controller\HomeController;
use App\Controller\UserController;
use App\Controller\ToolController;
use App\Controller\FoodController;


// Instanciation des controllers
$homeController = new HomeController();
$userController = new UserController();
$toolController = new ToolController();
$foodController = new FoodController();


// Routage depuis le path
switch ($path) {
    case '/':
        $homeController->home();
        break;
    case '/connection':
        $userController->connection();
        break;
    case '/register':
        $userController->register();
        break;
    case '/login':
        $userController->login();
        break;
    case '/logout':
        $userController->logout();
        break;
    case '/meal':
        $foodController->meal();
        break;
    case '/meal/search':
        $foodController->search();
        break;
    case '/bmi':
        $toolController->bmi();
        break;
    default:
        echo "Erreur 404";
        break;
}
