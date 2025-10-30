<?php
require_once __DIR__ . '/db_config/db.php'; //récupérer la connexion PDO.

$page = $_GET['page'] ?? 'home'; // récupère le paramètre page dans l’URL + par défaut on affiche la page home.
$controllers = [
    'home' => 'HomeController', // index.php?page=home
    'add' => 'AddContactController',
    'view' => 'ViewContactController',
    'edit' => 'EditContactController',
    'delete' => 'DeleteContactController',


];

if (array_key_exists($page, $controllers)) {
    require_once __DIR__ . "/app/Controllers/{$controllers[$page]}.php";
    $controller = new $controllers[$page]($pdo); // Crée une instance du contrôleur correspondant et $pdo est passé au constructeur pour que le contrôleur puisse accéder au DAO et à la base de données.
    $controller->index(); // Appelle la méthode index() du contrôleur exemple: "HomeController::index()" récupère tous les contacts et inclut la vue home.php.
} else {
    echo "Page non trouvée !";
}