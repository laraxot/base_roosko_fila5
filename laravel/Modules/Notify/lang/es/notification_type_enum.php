<?php

declare(strict_types=1);

return [
    'values' => [
        'email' => [
            'label' => 'Correo electrónico',
            'color' => 'info',
            'icon' => 'heroicon-o-envelope',
            'description' => 'Notificación por correo electrónico',
        ],
        'sms' => [
            'label' => 'SMS',
            'color' => 'warning',
            'icon' => 'heroicon-o-device-phone-mobile',
            'description' => 'Notificación por mensaje de texto',
        ],
        'push' => [
            'label' => 'Push',
            'color' => 'success',
            'icon' => 'heroicon-o-bell-alert',
            'description' => 'Notificación push en el dispositivo',
        ],
    ],
];
