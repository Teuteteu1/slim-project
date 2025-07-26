<?php

declare(strict_types=1);

namespace App\validators;

class UserValidator{
    public function validarRegistro($data){
        $nome = $this->validarNome($data['nome']);
        $senha = $this->validarSenha($data['senha']);
        $email = $this->validarEmail($data['email']);
        $telefone = $this->validarTelefone($data['telefone']);
        return  [
                'nome' => $nome,
                'senha' => $senha,
                'email' => $email,
                'telefone' => $telefone,
        ];
    }
    public function validarLogin($data){
        $email = $this->validarEmail($data['email']);
        return $email === true;
    }

    protected function validarEmail($email){
        $email = trim($email);
        if(empty($email)) return false;
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    protected function validarNome($nome){
        $nome = trim($nome);
        if(empty($nome)) return false;
        if(mb_strlen($nome) < 2 || mb_strlen($nome) >= 100) return false;
        if(!preg_match('/^[\p{L}\s]+$/u', $nome)) return false;
        return $nome;
    }
    protected function validarTelefone($telefone){
        $telefone = trim($telefone);
        if(empty($telefone)) return false;
        if(preg_match('/\D/', $telefone)) return false;
        if(strlen($telefone) !== 13) return false;
        return $telefone;
    }
    protected function validarSenha($senha){
        if(empty($senha)) return false;
        if(!preg_match('/^(?=.*[a-z])(?=.*[A-Z]).+$/' ,$senha)) return false;
        $senha_encriptada = password_hash($senha, PASSWORD_DEFAULT);
        return $senha_encriptada;
    }
};
