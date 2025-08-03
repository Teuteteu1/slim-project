<?php

declare(strict_types=1);

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

return [
            'settings' => [
                'name' => 'Example Slim Application', 
                'displayErrorDetails' => true, 
                'logErrorDetails' => true, 
                'logErrors' => true, 
                'logger' => [
                    'name' => 'Slim-app',
                    'path' => __DIR__ . '/../logs/app.log',
                    'level' => 'debug',
                ],
                
            ],
            'dbSettings' => [
                    'driver' => $_ENV['DB_DRIVER'],
                    'host' => $_ENV['DB_HOST'],
                    'database' => $_ENV['DB_NAME'],
                    'username' => $_ENV['DB_USER'],
                    'password' => $_ENV['DB_PASS'],
                    'charset' => $_ENV['DB_CHARSET']
                    // 'flags' => $_ENV['DB_FLAGS'],
            ],
];

// return function (ContainerBuilder $containerBuilder){
//     $containerBuilder->addDefinitions([
//             'settings' => [
//                 'name' => 'Example Slim Application', 
//                 'displayErrorDetails' => true, 
//                 'logErrorDetails' => true, 
//                 'logErrors' => true, 
//                 'logger' => [
//                     'name' => 'Slim-app',
//                     'path' => __DIR__ . '/../logs/app.log',
//                     'level' => 'debug',
//                 ],
//                 // 'dbSettings' => [
//                 //     'driver' => $_ENV['DB_DRIVER'],
//                 //     'host' => $_ENV['DB_HOST'],
//                 //     'name' => $_ENV['DB_NAME'],
//                 //     'username' => $_ENV['DB_USER'],
//                 //     'password' => $_ENV['DB_PASS'],
//                 //     // 'flags' => $_ENV['DB_FLAGS'],
//                 // ],
//         ],
//         ]);
// };
// return function (Container $container){
//     $container->set('settings', function() {
//         return [
//             'name' => 'Example Slim Application', 
//             'displayErrorDetails' => true, 
//             'logErrorDetails' => true, 
//             'logErrors' => true, 
//             'logger' => [
//                 'name' => 'Slim-app',
//                 'path' => __DIR__ . '/../logs/app.log',
//                 'level' => 'Logger::DEBUG',

//             ]
//         ];
//     });
// };