<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Temporary upload',
        'group' => 'Temporary upload',
        'icon' => 'Temporary upload',
        'sort' => '96',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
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
    'actions' => [
        'create' => [
            'label' => 'Create temporary upload',
        ],
        'edit' => [
            'label' => 'Edit temporary upload',
        ],
        'delete' => [
            'label' => 'Delete temporary upload',
        ],
    ],
];
