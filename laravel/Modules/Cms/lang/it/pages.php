<?php

declare(strict_types=1);

return [
    'fields' => [
        'title' => [
            'label' => 'Titolo',
        ],
        'slug' => [
            'label' => 'Indirizzo (slug)',
        ],
        'description' => [
            'label' => 'Descrizione',
        ],
        'middleware' => [
            'label' => 'Middleware',
        ],
    ],
    'actions' => [
        'delete' => [
            'tooltip' => '',
            'icon' => 'delete',
            'label' => 'Elimina',
        ],
        'edit' => [
            'icon' => 'edit',
            'label' => 'Modifica',
        ],
        'create' => [
            'label' => 'Crea',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
        'view' => [
            'label' => 'Visualizza',
        ],
    ],
];
