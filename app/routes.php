<?php

declare(strict_types=1);
use Slim\App;
use App\Controllers\HomeController;
use src\Application\Middleware\SessionMiddleware;


return function(App $app, ?Array $middleware = null){
    $app->get('/', [HomeController::class, 'index']);
    $app->get('/find/[{id}]', [HomeController::class, 'find']);
    
        $app->get('/register', [HomeController::class, 'registerInput']);
        $app->post('/register', [HomeController::class, 'register']);

        $app->get('/login', [HomeController::class, 'loginInput']);
        $app->post('/login', [HomeController::class, 'login']);

        $app->get('/logout', [HomeController::class, 'logout']);

        $app->get('/checksession', [HomeController::class, 'checkSession']);

        $app->get('/email', [HomeController::class, 'email']);
        $app->post('/email', [HomeController::class, 'emailSend']);

};