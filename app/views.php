<?php

declare(strict_types=1);

namespace App\Factory\Views;

use Slim\Views\Twig;
use Twig\Loader\FilesystemLoader;

    $loader = new FilesystemLoader(__DIR__ . '/views');
    $twig = new Twig($loader, [
        'cache' => false,
    ]);
    return $twig;  
