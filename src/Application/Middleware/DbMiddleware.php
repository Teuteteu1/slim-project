<?php

declare(strict_types=1);

namespace src\Application\Middleware;

use Psr\Http\Message\ResponseInterface as ResponseInterface;
use Slim\Psr7\Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface as Middleware;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use App\Database\Connection;
use PDO;

class DbMiddleware implements Middleware{
    private ?PDO $pdo;
    private object $conn;

    public function __construct()
    {
        require_once __DIR__ . '/../../../app/connection.php';
            // $conn = new Connection;
            // $this->conn = $conn;
            try{
                $pdo = $conn->getConnection();
            } catch(\PDOException $e){
                $pdo = null;
            }
            $this->pdo = $pdo;
    }

    public function process(Request $request, RequestHandler $handler): ResponseInterface
    {        
        if($this->pdo !== null){
            $check = $this->conn->testConnection($this->pdo);
            if(!$check){
                $_SESSION['error'] = 'Erro ao conectar com o banco de dados';
                return (new Response())->withHeader('Location', "/")->withStatus(500);                  
            };
        } else{
            $_SESSION['error'] = 'Erro ao conectar com o banco de dados';
            return (new Response())->withHeader('Location', "/")->withStatus(500);        
        }
        $request = $request->withAttribute('pdo', $this->pdo);
        return $handler->handle($request);
    }

}