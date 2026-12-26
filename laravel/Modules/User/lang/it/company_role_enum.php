<?php

declare(strict_types=1);

return [
    'label' => 'Ruolo nella ditta',
    'values' => [
        'owner' => [
            'label' => 'Titolare',
            'color' => 'success',
            'icon' => 'heroicon-o-key',
            'description' => 'Vede prezzi, margini e gestisce utenti e ditta.',
        ],
        'foreman' => [
            'label' => 'Capo',
            'color' => 'primary',
            'icon' => 'heroicon-o-clipboard-document-check',
            'description' => 'Convalida ore e assegna il lavoro, senza margini.',
        ],
        'worker' => [
            'label' => 'Operaio',
            'color' => 'info',
            'icon' => 'heroicon-o-wrench-screwdriver',
            'description' => 'Vede solo il lavoro assegnato, mai prezzi o margini.',
        ],
    ],
];
