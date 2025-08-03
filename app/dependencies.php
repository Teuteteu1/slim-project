<?php

declare(strict_types=1);

return array_merge(
        require __DIR__ . '/dependencies/settings.php',
        require __DIR__ . '/dependencies/logger.php',
        require __DIR__ . '/dependencies/database/connect.php',
        require __DIR__ . '/dependencies/twig.php',
);
