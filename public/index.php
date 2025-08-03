<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/../vendor/autoload.php';
use Slim\Factory\AppFactory;
use Slim\Views\TwigMiddleware;
use Slim\Views\Twig;
use App\Database\Connection;
use DI\Container;
use DI\ContainerBuilder;


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$containerBuilder = new ContainerBuilder();
$containerBuilder->addDefinitions(
    require __DIR__ . '/../app/settings.php',
    require __DIR__ . '/../app/logger.php',
    require __DIR__ . '/../app/database/connect.php',
    require __DIR__ . '/../app/twig.php',
);
$container = $containerBuilder->build();
AppFactory::setContainer($container);
$app = AppFactory::create();


$twig = $container->get(Twig::class);
$app = AppFactory::create();
$app->add(TwigMiddleware::create($app, $twig));

// $createControllers = require __DIR__ . '/../app/createControllers.php';
// $controllers = $createControllers();

// $middleware = require __DIR__ . '/../app/middleware.php';
// $middleware = $middleware($pdo);

$routes = require __DIR__ .  '/../app/routes.php';
$routes($app);


$app->run();