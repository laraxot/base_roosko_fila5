<?php

declare(strict_types=1);

return [
    'label' => 'Rol en la empresa',
    'values' => [
        'owner' => [
            'label' => 'Titular',
            'color' => 'success',
            'icon' => 'heroicon-o-key',
            'description' => 'Ve precios y márgenes, gestiona usuarios y empresa.',
        ],
        'foreman' => [
            'label' => 'Encargado',
            'color' => 'primary',
            'icon' => 'heroicon-o-clipboard-document-check',
            'description' => 'Valida horas y asigna el trabajo, sin márgenes.',
        ],
        'worker' => [
            'label' => 'Operario',
            'color' => 'info',
            'icon' => 'heroicon-o-wrench-screwdriver',
            'description' => 'Ve solo el trabajo asignado, nunca precios ni márgenes.',
        ],
    ],
];
