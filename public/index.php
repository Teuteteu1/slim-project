<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/../vendor/autoload.php';
// Antes que fale algo eu não pude usar di(não perunte porque)
use Slim\Factory\AppFactory;
use Slim\Views\TwigMiddleware;
use App\Database\Connection;

$app = AppFactory::create();

$twig = require __DIR__ . '/../app/views.php';
$app->add(TwigMiddleware::create($app, $twig));

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();


require __DIR__ . '/../app/connection.php';
try {
    $conn = new Connection;
    $pdo = $conn->getConnection();
} catch (PDOException $e) {
    $pdo = null;
    $pdoError = $e->getMessage();
    $_SESSION['flash_error'] = "Erro na conexão com sistema";
}

$createControllers = require __DIR__ . '/../app/createControllers.php';
$controllers = $createControllers($twig, $pdo);

$middleware = require __DIR__ . '/../app/middleware.php';
$middleware = $middleware($pdo);

$routes = require __DIR__ .  '/../app/routes.php';
$routes($app, $controllers, $middleware);


$app->run();