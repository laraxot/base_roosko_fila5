<?php

declare(strict_types=1);

return [
    'title' => 'Attachments',
    'label' => 'Upload attachment',
    'fields' => [
        'file' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'File',
        ],
        'file_hint' => [
            'label' => '',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'name' => [
            'label' => 'Name',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'name_hint' => [
            'label' => 'file name',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'navigation' => [
        'label' => 'Upload attachment',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
        'name' => 'Add attachment action',
        'plural' => 'Add attachment action',
    ],
    'plural_label' => 'Missing Plural label',
    'actions' => [
        'create' => [
            'label' => 'Create add attachment action',
        ],
        'edit' => [
            'label' => 'Edit add attachment action',
        ],
        'delete' => [
            'label' => 'Delete add attachment action',
        ],
    ],
];
