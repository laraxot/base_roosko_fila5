<?php

declare(strict_types=1);

return [
    'fields' => [
        'background_color' => [
            'tooltip' => '',
            'label' => 'Background colour',
        ],
        'background' => [
            'tooltip' => '',
            'label' => 'Background image',
        ],
        'overlay_color' => [
            'tooltip' => '',
            'label' => 'Overlay colour',
        ],
        'overlay_opacity' => [
            'tooltip' => '',
            'label' => 'Overlay opacity (%)',
        ],
        'class' => [
            'tooltip' => '',
            'label' => 'CSS class',
        ],
        'style' => [
            'tooltip' => '',
            'label' => 'Inline style',
        ],
        'view' => [
            'tooltip' => '',
            'label' => 'Template',
        ],
    ],
    'navigation' => [
        'label' => 'Header',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => [
            'name' => 'General',
            'description' => 'General settings',
        ],
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
        'name' => 'Header',
        'plural' => 'Header',
    ],
    'label' => 'Header',
    'plural_label' => 'Header',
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
    'title' => 'Site header',
];
