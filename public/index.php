<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/../vendor/autoload.php';
use Slim\Factory\AppFactory;
use Slim\Views\TwigMiddleware;
use Slim\Views\Twig;
use DI\Container;
use DI\ContainerBuilder;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

$containerBuilder = new ContainerBuilder();
$containerBuilder->addDefinitions(
    require __DIR__ . '/../app/dependencies.php',
);
$container = $containerBuilder->build();
AppFactory::setContainer($container);
$app = AppFactory::create();


$twig = $container->get(Twig::class);
$app = AppFactory::create();
$app->add(TwigMiddleware::create($app, $twig));

$routes = require __DIR__ .  '/../app/routes.php';
$routes($app);


$app->run();