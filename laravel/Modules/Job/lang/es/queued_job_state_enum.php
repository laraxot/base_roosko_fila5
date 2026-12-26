<?php

declare(strict_types=1);

return [
    'values' => [
        'running' => [
            'label' => 'En ejecución',
            'color' => 'primary',
            'icon' => 'heroicon-o-arrow-path',
            'description' => 'Un worker lo está ejecutando',
        ],
        'expired' => [
            'label' => 'Por reintentar',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Tomado por un worker y nunca terminado',
        ],
        'waiting' => [
            'label' => 'En espera',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
            'description' => 'Listo, a la espera de un worker',
        ],
        'delayed' => [
            'label' => 'Programado',
            'color' => 'info',
            'icon' => 'heroicon-o-calendar-days',
            'description' => 'Empezará más tarde',
        ],
    ],
];
