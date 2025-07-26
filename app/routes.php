<?php

declare(strict_types=1);
use Slim\App;



return function(App $app, Array $controllers, Array $middleware){
    $app->get('/', [$controllers['home'], 'index']);
    $app->get('/find[/{id}]', [$controllers['home'], 'find'])->add([$middleware['Example'], 'isLogged']);
    
        $app->get('/register', [$controllers['home'], 'registerInput']);
        $app->post('/register', [$controllers['home'], 'register']);

        $app->get('/login', [$controllers['home'], 'loginInput']);
        $app->post('/login', [$controllers['home'], 'login']);

        $app->get('/logout', [$controllers['home'], 'logout']);

        $app->get('/checksession', [$controllers['home'], 'checkSession']);

        $app->get('/email', [$controllers['home'], 'email']);
        $app->post('/email', [$controllers['home'], 'emailSend']);

};