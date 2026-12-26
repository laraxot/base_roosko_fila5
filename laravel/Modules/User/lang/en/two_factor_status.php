<?php

declare(strict_types=1);

return [
    'values' => [
        'enabled' => [
            'label' => 'Enabled',
            'color' => 'success',
            'icon' => 'heroicon-o-shield-check',
            'description' => 'The user has set up the authenticator app',
        ],
        'disabled' => [
            'label' => 'Disabled',
            'color' => 'gray',
            'icon' => 'heroicon-o-shield-exclamation',
            'description' => 'The user signs in with the password only',
        ],
    ],
];
