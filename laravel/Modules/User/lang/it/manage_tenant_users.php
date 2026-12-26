<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Utenti',
        'plural_label' => 'Utenti',
        'group' => '',
        'icon' => 'heroicon-o-users',
        'sort' => 30,
    ],
    'title' => 'Utenti',
    'label' => 'Utenti',
    'plural_label' => 'Utenti',
    'fields' => [
        'id' => ['label' => 'ID'],
        'name' => ['label' => 'Nome'],
        'email' => ['label' => 'Email'],
        'email_verified_at' => ['label' => 'Email verificata il'],
        'password' => ['label' => 'Password'],
        'password_confirmation' => ['label' => 'Conferma password'],
        'created_at' => ['label' => 'Creato il'],
    ],
];
