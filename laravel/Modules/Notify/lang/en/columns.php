<?php

declare(strict_types=1);

return [
    'contact' => [
        'label' => 'Contact',
        'empty_state' => 'No contact',
        'verified' => 'Verified',
        'sms' => 'SMS',
        'email' => 'Email',
        'tooltip' => [
            'type' => 'Type',
            'verified' => 'Verified',
            'sms_sent' => 'SMS sent',
            'email_sent' => 'Emails sent',
        ],
    ],
    'navigation' => [
        'label' => 'Missing Navigation Label',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
        'name' => 'Columns',
        'plural' => 'Columns',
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
            'label' => 'Create columns',
        ],
        'edit' => [
            'label' => 'Edit columns',
        ],
        'delete' => [
            'label' => 'Delete columns',
        ],
    ],
];
