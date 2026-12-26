<?php

declare(strict_types=1);

return [
    'label' => 'Company role',
    'values' => [
        'owner' => [
            'label' => 'Owner',
            'color' => 'success',
            'icon' => 'heroicon-o-key',
            'description' => 'Sees prices and margins, manages users and company.',
        ],
        'foreman' => [
            'label' => 'Foreman',
            'color' => 'primary',
            'icon' => 'heroicon-o-clipboard-document-check',
            'description' => 'Approves hours and assigns work, no margins.',
        ],
        'worker' => [
            'label' => 'Worker',
            'color' => 'info',
            'icon' => 'heroicon-o-wrench-screwdriver',
            'description' => 'Sees only assigned work, never prices or margins.',
        ],
    ],
];
