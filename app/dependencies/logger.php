<?php

use Monolog\Logger;
use Monolog\Processor\UidProcessor;
use Psr\Container\ContainerInterface;
use Psr\Log\LoggerInterface;
use Monolog\Handler\StreamHandler;

return [
        LoggerInterface::class => DI\factory(function (ContainerInterface $c): LoggerInterface {
            $settings = $c->get('settings')['logger'];   
            $logger = new Logger($settings['name']);
            $processor = new UidProcessor;
            $logger->pushProcessor($processor);
            $handler = new StreamHandler($settings['path'], $settings['level']);
            $logger->pushHandler($handler);
            return $logger;
        })
    ];

// return function(ContainerBuilder $containerBuilder){
//     $containerBuilder->addDefinitions([
//         LoggerInterface::class => function (ContainerInterface $c) {
//             $settings = $c->get('settings')['logger'];   
//             $logger = new Logger($settings['name']);
//             $processor = new UidProcessor;
//             $logger->pushProcessor($processor);
//             $handler = new StreamHandler($settings['path'], $settings['level']);
//             $logger->pushHandler($handler);
//             return $logger;
//         }, 
//     ]);
// };