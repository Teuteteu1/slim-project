<?php

declare(strict_types=1);

use DI\ContainerBuilder;

return function(ContainerBuilder $c){
    $c->addDefinitions(
        require __DIR__ . '/dependencies/settings.php',
        require __DIR__ . '/dependencies/logger.php',
        require __DIR__ . '/dependencies/database/connect.php',
        require __DIR__ . '/dependencies/twig.php',
    );
};