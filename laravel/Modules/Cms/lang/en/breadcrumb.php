<?php

declare(strict_types=1);

return [
    'fields' => [
        'background_color' => [
            'label' => 'Background colour',
        ],
        'background' => [
            'label' => 'Background image',
        ],
        'overlay_color' => [
            'label' => 'Overlay colour',
        ],
        'overlay_opacity' => [
            'label' => 'Overlay opacity (%)',
        ],
        'class' => [
            'label' => 'CSS class',
            'placeholder' => 'Breadcrumb CSS class',
        ],
        'style' => [
            'label' => 'Inline style',
            'placeholder' => 'Breadcrumb CSS style',
        ],
        'view' => [
            'label' => 'Template',
        ],
    ],
    'actions' => [
        'updateAction' => [
            'label' => 'Save changes',
            'tooltip' => '',
        ],
    ],
    'messages' => [
        'saved' => 'Settings saved',
        'error' => 'Could not save the settings',
    ],
    'navigation' => [
        'group' => [
            'name' => 'Site',
        ],
    ],
    'title' => 'Breadcrumb',
];
