<?php

declare(strict_types=1);

return [
    'fields' => [
        'password' => [
            'label' => 'Password',
            'placeholder' => 'Inserisci la password',
            'help' => 'La password deve essere di almeno 8 caratteri',
            'validation' => [
                'required' => 'La password è obbligatoria',
                'min' => 'La password deve essere di almeno 8 caratteri',
                'max' => 'La password non può superare i 255 caratteri',
            ],
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'password_confirmation' => [
            'label' => 'Conferma Password',
            'placeholder' => 'Conferma la password',
            'help' => 'Reinserisci la password per confermare',
            'validation' => [
                'required' => 'La conferma della password è obbligatoria',
                'min' => 'La password deve essere di almeno 8 caratteri',
                'max' => 'La password non può superare i 255 caratteri',
                'same' => 'Le password non coincidono',
            ],
        ],
    ],
    'requirements' => [
        'min' => 'Almeno :min caratteri',
        'with' => ', con :list',
        'mixed_case' => 'una lettera maiuscola e una minuscola',
        'letters' => 'una lettera',
        'numbers' => 'un numero',
        'symbols' => 'un carattere speciale',
        'uncompromised' => 'Non deve risultare compromessa in fughe di dati note.',
    ],
];
