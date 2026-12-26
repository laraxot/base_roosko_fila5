<?php

declare(strict_types=1);

return [
    'list_log_activities' => [
        'label' => 'History',
        'tooltip' => 'View modification history',
        'icon' => 'heroicon-o-clock',
        'color' => 'gray',
        'modal' => [
            'heading' => 'Modification History',
            'description' => 'View all modifications made to this record',
        ],
        'view_all' => 'View All',
        'close' => 'Close',
        'messages' => [
            'no_activities' => 'No modifications recorded for this record',
            'loading' => 'Loading history...',
        ],
    ],
    'navigation' => [
        'label' => 'Missing Navigation Label',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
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
            'label' => 'Create actions',
        ],
        'edit' => [
            'label' => 'Edit actions',
        ],
        'delete' => [
            'label' => 'Delete actions',
        ],
    ],
];
