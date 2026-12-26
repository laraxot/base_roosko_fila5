<?php

declare(strict_types=1);

return [
    'values' => [
        'smtp' => [
            'label' => 'SMTP (.env)',
            'color' => 'primary',
            'icon' => 'heroicon-o-server',
        ],
        'mailtrap' => [
            'label' => 'Mailtrap',
            'color' => 'warning',
            'icon' => 'heroicon-o-beaker',
        ],
        'mailjet' => [
            'label' => 'Mailjet',
            'color' => 'info',
            'icon' => 'heroicon-o-envelope',
        ],
        'mailgun' => [
            'label' => 'Mailgun',
            'color' => 'danger',
            'icon' => 'heroicon-o-envelope',
        ],
        'ses' => [
            'label' => 'Amazon SES',
            'color' => 'warning',
            'icon' => 'heroicon-o-cloud',
        ],
        'postmark' => [
            'label' => 'Postmark',
            'color' => 'warning',
            'icon' => 'heroicon-o-envelope',
        ],
        'resend' => [
            'label' => 'Resend',
            'color' => 'gray',
            'icon' => 'heroicon-o-paper-airplane',
        ],
        'sendmail' => [
            'label' => 'Sendmail',
            'color' => 'gray',
            'icon' => 'heroicon-o-command-line',
        ],
        'log' => [
            'label' => 'Log (nessun invio reale)',
            'color' => 'gray',
            'icon' => 'heroicon-o-document-text',
        ],
        'custom-smtp' => [
            'label' => 'SMTP personalizzato',
            'color' => 'primary',
            'icon' => 'heroicon-o-adjustments-horizontal',
        ],
    ],
    'not_configured' => 'non configurato',
];
