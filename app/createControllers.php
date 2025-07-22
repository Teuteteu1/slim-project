<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use \Slim\Views\Twig;


return function(Twig $twig, PDO $pdo): array {
    return [
        'home' => new HomeController($twig, $pdo),
    ];
};