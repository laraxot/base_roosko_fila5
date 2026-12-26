<?php

declare(strict_types=1);

return [
    'values' => [
        'enabled' => [
            'label' => 'Activada',
            'color' => 'success',
            'icon' => 'heroicon-o-shield-check',
            'description' => 'El usuario ha configurado la aplicación de autenticación',
        ],
        'disabled' => [
            'label' => 'Desactivada',
            'color' => 'gray',
            'icon' => 'heroicon-o-shield-exclamation',
            'description' => 'El usuario accede solo con la contraseña',
        ],
    ],
];
