<?php

declare(strict_types=1);

use src\Application\Middleware\ExampleMiddleware;

return function (PDO $pdo){
   return
       [
          'Example' => new ExampleMiddleware($pdo),
       ];
    
};