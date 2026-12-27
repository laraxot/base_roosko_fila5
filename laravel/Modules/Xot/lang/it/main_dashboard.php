<?php

declare(strict_types=1);

return [
    'title' => 'Pannello principale',
    'subheading' => "Scegli l'area in cui lavorare.",
    'sections' => [
        'no_modules' => [
            'description' => 'Nessun modulo da mostrare: al tuo utente non è assegnato il ruolo di alcun modulo.',
        ],
        'empty' => [
            'label' => 'Vuoto',
            'heading' => 'Nessun Dato',
        ],
    ],
    'actions' => [
        'il-mio-profilo' => [
            'icon' => 'il-mio-profilo',
        ],
        'open' => [
            'label' => 'Apri',
        ],
        'open_panel' => [
            'label' => 'Apri :name',
        ],
    ],
    'label' => 'Pannello principale',
    'plural_label' => 'Pannelli principali',
    'navigation' => [
        'name' => 'Pannello principale',
        'plural' => 'Pannelli principali',
        'group' => [
            'name' => 'Generale',
            'description' => 'Impostazioni generali',
        ],
        'modules_group' => 'Aree di lavoro',
        'label' => 'Pannello principale',
        'sort' => 1,
        'icon' => 'heroicon-o-home',
    ],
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
];
