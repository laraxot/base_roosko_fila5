<?php

declare(strict_types=1);

return [
    'fields' => [
        'view' => [
            'label' => 'Template',
            'tooltip' => 'Select the view to display',
            'helper_text' => '',
            'description' => '',
        ],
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
        ],
        'style' => [
            'label' => 'Inline style',
        ],
    ],
    'actions' => [
        'updateAction' => [
            'label' => 'Save changes',
            'tooltip' => '',
            'icon' => 'heroicon-o-pencil',
            'color' => 'primary',
        ],
    ],
    'navigation' => [
        'label' => 'Missing Navigation Label',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => [
            'name' => 'General',
            'description' => 'General settings',
        ],
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'messages' => [
        'saved' => 'Settings saved',
        'error' => 'Could not save the settings',
    ],
    'title' => 'Site footer',
];
