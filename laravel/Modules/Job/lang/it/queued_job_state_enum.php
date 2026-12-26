<?php

declare(strict_types=1);

return [
    'values' => [
        'running' => [
            'label' => 'In esecuzione',
            'color' => 'primary',
            'icon' => 'heroicon-o-arrow-path',
            'description' => 'Un worker lo sta eseguendo',
        ],
        'expired' => [
            'label' => 'Da riprendere',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Preso da un worker e mai chiuso',
        ],
        'waiting' => [
            'label' => 'In attesa',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
            'description' => 'Pronto, in attesa di un worker',
        ],
        'delayed' => [
            'label' => 'Programmato',
            'color' => 'info',
            'icon' => 'heroicon-o-calendar-days',
            'description' => 'Partirà più tardi',
        ],
    ],
];
