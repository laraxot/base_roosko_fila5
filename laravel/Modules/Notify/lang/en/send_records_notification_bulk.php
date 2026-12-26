<?php

declare(strict_types=1);

return [
    'actions' => [
        'submit' => [
            'icon' => 'submit',
        ],
        'cancel' => [
            'icon' => 'cancel',
        ],
    ],
    'label' => 'Bulk notification to records',
    'plural_label' => 'Bulk notifications to records',
    'navigation' => [
        'name' => 'Bulk notification to records',
        'plural' => 'Bulk notification to records',
        'group' => [
            'name' => 'General',
            'description' => 'General settings',
        ],
        'label' => 'Bulk notification to records',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'fields' => [
        'id' => [
            'label' => 'Identifier',
            'tooltip' => 'Unique identifier of the record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Created on',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Last modified',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
];
