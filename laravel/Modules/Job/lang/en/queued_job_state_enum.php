<?php

declare(strict_types=1);

return [
    'values' => [
        'running' => [
            'label' => 'Running',
            'color' => 'primary',
            'icon' => 'heroicon-o-arrow-path',
            'description' => 'A worker is running it',
        ],
        'expired' => [
            'label' => 'To be retried',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Taken by a worker and never finished',
        ],
        'waiting' => [
            'label' => 'Waiting',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
            'description' => 'Ready, waiting for a worker',
        ],
        'delayed' => [
            'label' => 'Scheduled',
            'color' => 'info',
            'icon' => 'heroicon-o-calendar-days',
            'description' => 'It will start later',
        ],
    ],
];
