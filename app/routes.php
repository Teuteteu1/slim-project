<?php

declare(strict_types=1);
use Slim\App;
// use src\Application\Middleware\ExampleMiddleware;
$middleware = require __DIR__ . '/../app/middleware.php';


return function(App $app, Array $controllers) use ($middleware){
    $app->get('/', [$controllers['home'], 'index']);
    $app->get('/find[/{id}]', [$controllers['home'], 'find'])->add($middleware['Example']);
    $app->get('/register', [$controllers['home'], 'registerInput']);
    $app->post('/register', [$controllers['home'], 'register']);
};