<?php

declare(strict_types=1);

return [
    'values' => [
        'pending' => [
            'label' => 'Pending',
            'color' => 'gray',
            'icon' => 'heroicon-o-clock',
            'description' => 'Accepted, not sent yet',
        ],
        'processing' => [
            'label' => 'Processing',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-path',
            'description' => 'Being sent by the provider',
        ],
        'sent' => [
            'label' => 'Sent',
            'color' => 'info',
            'icon' => 'heroicon-o-paper-airplane',
            'description' => 'Handed over to the provider',
        ],
        'delivered' => [
            'label' => 'Delivered',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'The provider confirms delivery',
        ],
        'failed' => [
            'label' => 'Failed',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Could not be sent',
        ],
        'opened' => [
            'label' => 'Opened',
            'color' => 'success',
            'icon' => 'heroicon-o-envelope-open',
            'description' => 'The recipient opened the message',
        ],
        'clicked' => [
            'label' => 'Clicked',
            'color' => 'success',
            'icon' => 'heroicon-o-cursor-arrow-rays',
            'description' => 'The recipient clicked a link',
        ],
    ],
];
