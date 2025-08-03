<?php

declare(strict_types=1);

use App\Dependencies\Database\Connection;

return [
    Connection::class => DI\create(Connection::class)
        ->constructor(DI\get('dbSettings'), DI\get(Psr\Log\LoggerInterface::class)),

    
    PDO::class => DI\factory(function (Connection $connection): PDO {
        return $connection->createPdoConnection();
    }),
];