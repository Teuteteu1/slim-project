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

class SessionMiddleware implements Middleware{

    private PDO $pdo;

    public function __construct(PDO $pdo)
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
        if(isset($_SESSION['user_id'])){
            $usuario = (new User($this->pdo))->find($_SESSION['user_id']);
            if($usuario !== false){
                if($usuario['nivel'] == 0){
                    // Caso ele não tenha nível o suficiente
                    $_SESSION['error'] = 'Você não tem permissão para entrar nesta página';
                    return (new Response())->withHeader('Location', "/")->withStatus(403);                  
                };
            } else{
                // Caso usuário não exista
                $_SESSION['error'] = 'O usuário logado não existe';
                unset($_SESSION['user_id']);
                return (new Response())->withHeader('Location', "/")->withStatus(403);        
            }
        } else{
            // Caso ele não esteja logado
            $_SESSION['error'] = 'Você não tem permissão para entrar nesta página';
            return (new Response())->withHeader('Location', "/")->withStatus(403);        
        }

        return $handler->handle($request);
    } 
      

    public function process(Request $request, RequestHandler $handler): ResponseInterface
    {
        if(!isset($_SESSION['user_id'])){
            $_SESSION['msg'] = 'Você não está logado';
            return (new Response())->withHeader('Location', "/")->withStatus(303);
        }
        return $handler->handle($request);
    }

}