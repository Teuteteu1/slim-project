<?php

declare(strict_types=1);

namespace src\Application\Middleware;

use Psr\Http\Message\ResponseInterface as ResponseInterface;
use Slim\Psr7\Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface as Middleware;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use PDO;
use App\Models\User;

class ExampleMiddleware implements Middleware{
    private PDO $pdo;
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function isLogged(?Request $request = null, ?RequestHandler $handler = null): ResponseInterface
    {

        if(!isset($_SESSION['user_id'])){
            return (new Response())->withHeader('Location', "/")->withStatus(303);
        }
        return $handler->handle($request);
    }

    public function isAllowed(Request $request, RequestHandler $handler): ResponseInterface
    {
        if(!isset($_SESSION['user_id'])){
            $usuario = (new User($this->pdo))->find($_SESSION['user_id']);
            $nivel = $usuario['nivel'];
            if($nivel !== false){
                switch ($nivel) {
                    case '0':
                        return (new Response())->withHeader('Location', "/")->withStatus(403);                
                        break;
                    default:
                        return (new Response())->withHeader('Location', "/")->withStatus(403);
                    break;
                }                    
            } else{
                return (new Response())->withHeader('Location', "/")->withStatus(500);        
            }
        }

        return $handler->handle($request);
    } 
      

    public function process(Request $request, RequestHandler $handler): ResponseInterface
    {
        if(!isset($_SESSION['user_id'])){
            return (new Response())->withHeader('Location', "/")->withStatus(303);
        }
        return $handler->handle($request);
    }

}