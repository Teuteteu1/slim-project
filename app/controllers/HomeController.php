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
        $twig = $this->twig;
        $data = [
            'nome'      => $_POST['nome'],
            'senha'     => $_POST['senha'],
            'email'     => $_POST['email'],
            'telefone'  => $_POST['telefone'],
        ];
        $validator = require __DIR__ . '/../helpers/UserValidator.php';
        $data = $validator($data);
        if ($data['nome'] === false) {
            return $response->withHeader('Location', '/?erro=nome_invalido')->withStatus(303);
        }

        if ($data['email'] === false) {
            return $response->withHeader('Location', '/?erro=email_invalido')->withStatus(303);
        }

        if ($data['senha'] === false) {
            return $response->withHeader('Location', '/?erro=senha_invalida')->withStatus(303);
        }

        if ($data['telefone'] === false) {
            return $response->withHeader('Location', '/?erro=telefone_invalido')->withStatus(303);
        }
        $data['senha'] = password_hash($data['senha'], PASSWORD_DEFAULT);
            $return = $this->model->create($data);
            if($return !== false){
                $id = $return;
                return $response->withHeader('Location', "/find/{$id}")->withStatus(303);
            } else{
                return $response->withHeader('Location', "/")->withStatus(400);
            }
            // $view = $twig->fromRequest($request);
    }

    public function login(Request $request, Response $response) {
            $data = [
                "nome"     => $_POST['nome'],
                "email"    => $_POST['email'],
                "telefone" => $_POST['telefone'],
            ];
            $id = $this->model->create($data);
            $twig = $this->twig;
            // $view = $twig->fromRequest($request);
            return $response->withHeader('Location', "/find/{$id}")->withStatus(303);
    }
}
