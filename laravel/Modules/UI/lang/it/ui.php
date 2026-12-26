<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Interfaccia',
        'plural' => 'Interfacce',
        'group' => 'Sistema',
        'label' => 'Interfaccia',
        'sort' => 70,
        'icon' => 'heroicon-o-squares-2x2',
    ],
    'label' => 'Ui',
    'plural_label' => 'Ui (Plurale)',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data Creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima Modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea Ui',
        ],
        'edit' => [
            'label' => 'Modifica Ui',
        ],
        'delete' => [
            'label' => 'Elimina Ui',
        ],
        'table_layout_toggle' => [
            'label' => 'Cambia Layout',
            'tooltip' => 'Cambia il layout della tabella',
        ],
    ],
    'blocks' => [
        'navigation' => [
            'items' => [
                'label' => 'Voci di navigazione',
                'help' => 'Le voci di navigazione da mostrare',
            ],
            'link_text' => [
                'label' => 'Testo link',
                'help' => 'Il testo del link',
            ],
            'link_url' => [
                'label' => 'URL link',
                'help' => "L'URL del link",
            ],
        ],
        'slider' => [
            'layout' => [
                'label' => 'Layout',
                'help' => 'Il layout dello slider',
            ],
        ],
    ],
];
