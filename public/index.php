<?php
require_once '../vendor/autoload.php';
require_once '../framework/autoload.php';
require_once '../controllers/MainController.php';
require_once "../controllers/Controller404.php";
require_once "../controllers/ObjectController.php";
require_once "../controllers/BaseAreaTwigController.php";
require_once "../controllers/SearchController.php";
require_once "../controllers/AreaObjectCreateController.php";
require_once "../controllers/TypeCreateController.php";
require_once "../controllers/AreaObjectDeleteController.php";
require_once "../controllers/AreaObjectUpdateController.php";
require_once "../middlewares/LooginRequiredMiddleware.php";
require_once "../controllers/SetWelcomeController.php";
require_once "../controllers/LoginController.php";
require_once "../controllers/LogoutController.php";

$loader = new \Twig\Loader\FilesystemLoader('../views');

$twig = new \Twig\Environment($loader, [
    "debug" => true
]);
$twig->addExtension(new \Twig\Extension\DebugExtension());

$context = [];

$pdo = new PDO("mysql:host=localhost;dbname=vasteras;charset=utf8", "root", "");

$router=new Router($twig, $pdo);
$router->add("/login", LoginController::class);
$router->add("/logout", LogoutController::class);
$router->add("/set-welcome/", SetWelcomeController::class)
    ->middleware(new LooginRequiredMiddleware);
$router->add("/", MainController::class)
    ->middleware(new LooginRequiredMiddleware);
$router->add("/vasteras-area/(?P<id>\d+)", ObjectController::class)
    ->middleware(new LooginRequiredMiddleware);
$router->add("/search", SearchController::class)
    ->middleware(new LooginRequiredMiddleware);
$router->add("/vasteras-area/create", AreaObjectCreateController::class)
    ->middleware(new LooginRequiredMiddleware);
$router->add("/new-type/create", TypeCreateController::class)
    ->middleware(new LooginRequiredMiddleware);
$router->add("/vasteras-area/(?P<id>\d+)/delete", AreaObjectDeleteController::class)
    ->middleware(new LooginRequiredMiddleware);
$router->add("/vasteras-area/(?P<id>\d+)/edit", AreaObjectUpdateController::class)
    ->middleware(new LooginRequiredMiddleware);
$router->get_or_default(Controller404::class);