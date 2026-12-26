<?php

declare(strict_types=1);

return [
    'actions' => [
        'delete' => [
            'icon' => 'delete',
        ],
        'cancel' => [
            'icon' => 'ui-cancel',
        ],
        'save' => [
            'icon' => 'ui-save',
        ],
        'logout' => [
            'icon' => 'ui-logout',
        ],
    ],
    'fields' => [
        'password' => [
            'label' => 'Password',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'email' => [
            'label' => 'E-mail',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'name' => [
            'label' => 'Nome',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'navigation' => [
        'name' => 'Edit User',
        'plural' => 'Edit User',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Edit User',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'label' => 'Edit User',
    'plural_label' => 'Edit User (Plurale)',
];
