<?php

return [
    'accepted'        => 'O campo :attribute deve ser aceito.',
    'active_url'      => 'O campo :attribute não é uma URL válida.',
    'after'           => 'O campo :attribute deve ser uma data posterior a :date.',
    'alpha'           => 'O campo :attribute deve conter apenas letras.',
    'confirmed'       => 'A confirmação de :attribute não confere.',
    'current_password' => 'A senha está incorreta.',
    'email'           => 'O campo :attribute deve ser um endereço de e-mail válido.',
    'lowercase'       => 'O campo :attribute deve ser em letras minúsculas.',
    'password' => [
        'letters' => 'O campo :attribute deve conter pelo menos uma letra.',
        'mixed'   => 'O campo :attribute deve conter pelo menos uma letra maiúscula e uma minúscula.',
        'numbers' => 'O campo :attribute deve conter pelo menos um número.',
        'symbols' => 'O campo :attribute deve conter pelo menos um símbolo.',
        'uncompromised' => 'O campo :attribute apareceu em um vazamento de dados. Por favor, escolha um :attribute diferente.',
    ],
    'max'             => [
        'array'   => 'O campo :attribute não pode ter mais que :max itens.',
        'file'    => 'O campo :attribute não pode ser maior que :max kilobytes.',
        'numeric' => 'O campo :attribute não pode ser maior que :max.',
        'string'  => 'O campo :attribute não pode ter mais que :max caracteres.',
    ],
    'numeric'         => 'O campo :attribute deve ser um número.',
    'min'             => [
        'array'   => 'O campo :attribute deve ter pelo menos :min itens.',
        'file'    => 'O campo :attribute deve ter pelo menos :min kilobytes.',
        'numeric' => 'O campo :attribute deve ser pelo menos :min.',
        'string'  => 'O campo :attribute deve ter pelo menos :min caracteres.',
    ],
    'required'        => 'O campo :attribute é obrigatório.',
    'string'          => 'O campo :attribute deve ser uma string.',
    'unique'          => 'O :attribute já está em uso.',

    'attributes' => [
        'name'     => 'nome',
        'email'    => 'e-mail',
        'password' => 'senha',
        'amount'   => 'valor',
    ],
];
