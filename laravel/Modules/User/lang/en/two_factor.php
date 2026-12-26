<?php

declare(strict_types=1);

return [
    'label' => 'Two-factor authentication (2FA)',
    'plural_label' => 'Two-factor authentication (2FA)',
    'fields' => [
        'status' => [
            'label' => '2FA',
            'placeholder' => '—',
            'helper_text' => 'Status of the user\'s authenticator app',
            'description' => 'Enabled when the user has set up the authenticator app from their profile',
        ],
    ],
    'status' => [
        'enabled' => 'Enabled',
        'disabled' => 'Disabled',
    ],
    'filters' => [
        'enabled' => '2FA enabled',
        'disabled' => '2FA disabled',
    ],
    'actions' => [
        'reset' => [
            'label' => 'Reset 2FA',
            'tooltip' => 'Clear the user\'s authenticator app and recovery codes',
            'modal_heading' => 'Reset 2FA?',
            'modal_description' => 'The authenticator app secret and recovery codes will be cleared. At the next login the user must set up 2FA again. Use only after verifying the user\'s identity, for example if they lost their phone.',
            'submit_label' => 'Yes, reset 2FA',
            'success' => '2FA reset: the user must set it up again at their next login.',
        ],
    ],
];
