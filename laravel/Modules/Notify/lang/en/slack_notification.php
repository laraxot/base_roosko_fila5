<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Slack Notification',
        'group' => 'Notifiche',
        'icon' => 'heroicon-o-paper-airplane',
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
            'label' => 'Create Slack notification',
        ],
        'edit' => [
            'label' => 'Edit Slack notification',
        ],
        'delete' => [
            'label' => 'Delete Slack notification',
        ],
        'save' => [
            'icon' => 'save',
        ],
    ],
];
