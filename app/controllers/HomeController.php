<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;
use App\validators\UserValidator;

use PDO;

use App\Models\User;

class HomeController{
    protected Twig $twig;
    protected object $model;
    protected object $validator;

    public function __construct(Twig $twig, PDO $pdo){
        $this->twig = $twig;
        $this->model = new User($pdo);
        $this->validator = new UserValidator();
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
            return $view->render($response, 'user/register.html.twig');
    }

    public function register(Request $request, Response $response) {
        $twig = $this->twig;
        $data = [
            'nome'      => $_POST['nome'],
            'senha'     => $_POST['senha'],
            'email'     => $_POST['email'],
            'telefone'  => $_POST['telefone'],
        ];
        $data = $this->validator->validarRegistro($data);
        foreach($data AS $key => $value){
            if($value === false){
                $_SESSION['error'] = ucfirst($key) . 'inválido';
                return $response->withHeader('Location', '/')->withStatus(303);
                exit();
            }
        }
        $return = $this->model->create($data);
            if($return !== false){
                $id = $return;
                $_SESSION['user_id'] = $id;
                return $response->withHeader('Location', "/find/{$id}")->withStatus(303);
            } else{
                $_SESSION['error'] = 'Erro no cadastro';
                return $response->withHeader('Location', "/")->withStatus(400);
            }
            // $view = $twig->fromRequest($request);
    }

    public function loginInput(Request $request, Response $response) {
            $twig = $this->twig;
            $view = $twig->fromRequest($request);
            return $view->render($response, 'user/login.html.twig');
    }


    public function login(Request $request, Response $response) {
            $data = [
                "senha"     => $_POST['senha'],
                "email"    => $_POST['email'],
            ];
            $result = $this->validator->validarLogin($data);
            if(!$result){
                $_SESSION['error'] = 'Email inválido';
                return $response->withHeader('Location', '/')->withStatus(401);   
            }
            $email = $data['email'];
            $senha = $data['senha'];
            $user = $this->model->findBy('email', $email);
            if(!$user){
                $_SESSION['error'] = 'Email ou senha incorreto(s)';
                return $response->withHeader('Location', '/')->withStatus(401);   
            }
            if(!password_verify($senha, $user['senha'])){
                $_SESSION['error'] = 'Email ou senha incorreto(s)';
                return $response->withHeader('Location', '/')->withStatus(401);   
            }
            // $view = $twig->fromRequest($request);
            $_SESSION['user_id'] = $user['id'];
            return $response->withHeader('Location', "/find/{$user['id']}")->withStatus(303);
    }


    public function checkSession(Request $request, Response $response){
        $twig = $this->twig;
        $view = $twig->fromRequest($request);
        if(!isset($_SESSION['user_id'])){
            $data = false;
        } else{
            $id = $_SESSION['user_id'];
            $data = $this->model->find($id);
        }
        return $view->render($response, 'check_session.html.twig', ['userInfo' => $data[0]]);   
    }



    public function email(Request $request, Response $response) {
            $twig = $this->twig;
            $view = $twig->fromRequest($request);
            $mailer = require __DIR__ . '/../Mail/mailer.php';
            $return = $mailer->send('mateusdejesusbarbosa@gmail.com', 'Alguém', '<h1>Oi =)</h1>');
            return $view->render($response, 'home.html.twig', ['nome' => 'Mateus']);
    }
}
