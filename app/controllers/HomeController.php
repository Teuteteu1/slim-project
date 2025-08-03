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
            $error = $_SESSION['error'] ?? '';
            return $view->render($response, 'home.html.twig', ['error' => $error]);
    }

    public function find(Request $request, Response $response, array $args) {
        $twig = $this->twig;
        $view = $twig->fromRequest($request);
        
        if(!isset($args['id'])){
            $response->getBody()->write('Parâmetro não fornecido');
            return $response;
        } else if(!is_numeric($args['id'])){
            $response->getBody()->write('Formato de parâmetro não compatível');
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
                $_SESSION['error'] = ucfirst($key) . ' inválido';
                return $response->withHeader('Location', '/')->withStatus(303);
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
                "email"    => $_POST['email'],
                "senha"     => $_POST['senha'],
            ];
            $result = $this->validator->validarLogin($data);
            if($result === false){
                $_SESSION['error'] = 'Email inválido';
                return $response->withHeader('Location', '/')->withStatus(303);   
            }
            $email = $data['email'];
            $senha = $data['senha'];
            $user = $this->model->findBy('email', $email);            

            if(empty($user)){
                $_SESSION['error'] = 'Email ou senha incorreto(s)';
                return $response->withHeader('Location', '/')->withStatus(303);   
            }
            $user = $user[0];
            if(!password_verify($senha, $user['senha'])){
                $_SESSION['error'] = 'Email ou senha incorreto(s)';
                return $response->withHeader('Location', '/')->withStatus(303);   
            }
            // $view = $twig->fromRequest($request);
            $_SESSION['user_id'] = $user['id'];
            return $response->withHeader('Location', "/find/{$user['id']}")->withStatus(303);
    }

    public function logout(Request $request, Response $response){
        session_destroy();
        session_start();
        return $response->withHeader('Location', "/")->withStatus(303);
    }


    public function checkSession(Request $request, Response $response){
        $twig = $this->twig;
        $view = $twig->fromRequest($request);
        if(!isset($_SESSION['user_id'])){
            $data = false;
        } else{
            $id = $_SESSION['user_id'];
            $data = $this->model->find($id)[0];
        }
        return $view->render($response, 'check_session.html.twig', ['userInfo' => $data]);   
    }



    public function email(Request $request, Response $response) {
            $msg = isset($_SESSION['msg']) ? $_SESSION['msg'] : '';

            $twig = $this->twig;
            $view = $twig->fromRequest($request);
            $users = $this->model->all();
            return $view->render($response, 'email.html.twig', ['users' => $users, 'msg' => $msg]);
    }

    public function emailSend(Request $request, Response $response) {

        $twig = $this->twig;
        $view = $twig->fromRequest($request);
        $data = [
            'user_id'  => $_POST['user'],
            'assunto'  => $_POST['assunto'],
            'conteudo' => $_POST['conteudo'],

        ];
        $user = $this->model->find($data['user_id']);
        if($user === false){
            $_SESSION['msg'] = 'Erro ao achar o usuário';
            return $response->withHeader('Location', "/email")->withStatus(303);
        }
        $user = $user[0];
        $email = $user['email'];
        $nome = $user['nome'];
        $mailer = require __DIR__ . '/../Mail/mailer.php';
        $return = $mailer->send($nome, $email, $data['assunto'], $data['conteudo']);
        if($return){
            $_SESSION['msg'] = 'Email enviado com sucesso';
            return $response->withHeader('Location', "/email")->withStatus(303);
        } else{
            $response->getBody()->write('Erro ao enviar Email');
            return $response->withStatus(400);
        }
    }
}
