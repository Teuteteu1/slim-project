<?php

declare(strict_types=1);

use src\Application\Middleware\SessionMiddleware;
use src\Application\Middleware\DbMiddleware;

// Aqui tem que ser tipo PDO, por enquanto
return function (PDO $pdo){
   return
       [
          'Database' => new DbMiddleware(),
          'Session' => new SessionMiddleware($pdo),
       ];
    
};