<?php

declare(strict_types=1);

return function ($data) {
    $valid = [
        'nome' => false,
        'email' => false,
        'senha' => false,
        'telefone' => false,
    ];

    $nome     = $data['nome'] ?? '';
    $email    = $data['email'] ?? '';
    $senha    = $data['senha'] ?? '';
    $telefone = $data['telefone'] ?? '';

    if (!empty($nome) && mb_strlen($nome) >= 2 && mb_strlen($nome) <= 100 && preg_match('/^[\pL\s_]+$/u', $nome)) {
        $valid['nome'] = $nome;
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $valid['email'] = $email;
    }
    if (preg_match('/[a-zA-Z]/', $senha) && preg_match('/[0-9]/', $senha)) {
        $valid['senha'] = $senha;
    }
    if (!empty($telefone) && mb_strlen($telefone) <= 20 && is_numeric($telefone)){
        $valid['telefone'] = $telefone;
    }

    return $valid;
};
