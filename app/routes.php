<?php

declare(strict_types=1);
use Slim\App;

return function(App $app, Array $controllers){
    $app->get('/', [$controllers['home'], 'index']);
    $app->get('/find[/{id}]', [$controllers['home'], 'find']);
    $app->get('/register', [$controllers['home'], 'registerInput']);
    $app->post('/register', [$controllers['home'], 'register']);
};