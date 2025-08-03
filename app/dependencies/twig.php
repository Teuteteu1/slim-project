<?php

declare(strict_types=1);


use Slim\Views\Twig;
use Psr\Container\ContainerInterface;
use Twig\Loader\FilesystemLoader;


return [
    'twig.template.path' => __DIR__ . '/../views',

    FileSystemLoader::class => DI\Create(FileSystemLoader::class)->constructor(DI\Get('twig.template.path')),
    // FileSystemLoader::class => function(ContainerInterface $c) {return new FileSystemLoader($c['twig.template.path']);},

    Twig::class => DI\factory(function (ContainerInterface $c): Twig {
        $loader = $c->get(FilesystemLoader::class);
        $twig = new Twig($loader, ['cache' => false]);
        return $twig;
    }
)
];