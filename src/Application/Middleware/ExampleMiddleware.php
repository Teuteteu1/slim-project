<?php

declare(strict_types=1);

namespace src\Application\Middleware;

use Psr\Http\Message\ResponseInterface as ResponseInterface;
use Slim\Psr7\Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface as Middleware;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;

class ExampleMiddleware implements Middleware{

    public function process(Request $request, RequestHandler $handler): ResponseInterface
    {
        if(!isset($_SESSION['id'])){
            return (new Response())->withHeader('Location', "/")->withStatus(303);
        }
        return $handler->handle($request);
    }

}