<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Users',
        'plural_label' => 'Users',
        'group' => '',
        'icon' => 'heroicon-o-users',
        'sort' => 30,
    ],
    'title' => 'Users',
    'label' => 'Users',
    'plural_label' => 'Users',
    'fields' => [
        'id' => ['label' => 'ID'],
        'name' => ['label' => 'Name'],
        'email' => ['label' => 'Email'],
        'email_verified_at' => ['label' => 'Email verified at'],
        'password' => ['label' => 'Password'],
        'password_confirmation' => ['label' => 'Confirm password'],
        'created_at' => ['label' => 'Created at'],
    ],
];
