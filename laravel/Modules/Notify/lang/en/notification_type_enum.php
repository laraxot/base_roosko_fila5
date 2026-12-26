<?php

declare(strict_types=1);

return [
    'values' => [
        'email' => [
            'label' => 'Email',
            'color' => 'info',
            'icon' => 'heroicon-o-envelope',
            'description' => 'Notification by email',
        ],
        'sms' => [
            'label' => 'SMS',
            'color' => 'warning',
            'icon' => 'heroicon-o-device-phone-mobile',
            'description' => 'Notification by text message',
        ],
        'push' => [
            'label' => 'Push',
            'color' => 'success',
            'icon' => 'heroicon-o-bell-alert',
            'description' => 'Push notification on a device',
        ],
    ],
];
