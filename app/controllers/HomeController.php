<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

use PDO;

use App\Models\User;

class HomeController{
    protected Twig $twig;
    protected object $model;

    public function __construct(Twig $twig, PDO $pdo){
        $this->twig = $twig;
        $this->model = new User($pdo);
    }

    public function index(Request $request, Response $response) {
            $twig = $this->twig;
            $view = $twig->fromRequest($request);
            return $view->render($response, 'home.html.twig', ['nome' => 'Mateus']);
    }

    public function find(Request $request, Response $response, array $args) {
        $twig = $this->twig;
        $view = $twig->fromRequest($request);
        
        if(!isset($args['id'])){
            $response->getBody()->write('Parâmetro não fornecido');
            return $response;
        }
        

            $id = $args['id'];
            $person = $this->model->find($id);

            return $view->render($response, 'home.html.twig', ['person' => $person]);
    }
    
    public function registerInput(Request $request, Response $response) {
            $twig = $this->twig;
            $view = $twig->fromRequest($request);
            return $view->render($response, 'register.html.twig');
    }

    public function register(Request $request, Response $response) {
            $data = [
                "nome"     => $_POST['nome'],
                "email"    => $_POST['email'],
                "telefone" => $_POST['telefone'],
            ];
            $id = $this->model->create($data);
            $twig = $this->twig;
            $view = $twig->fromRequest($request);
            return $view->render($response, 'home.html.twig', ['name' => $id]);
    }
}
