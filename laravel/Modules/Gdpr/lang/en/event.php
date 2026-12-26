<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Privacy Events',
        'plural' => 'Privacy Events',
        'group' => [
            'name' => 'GDPR',
            'description' => 'Privacy events register',
        ],
        'label' => 'Privacy Events',
        'sort' => '27',
        'icon' => 'gdpr-event',
    ],
    'fields' => [
        'event_type' => [
            'label' => 'Event Type',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'description' => [
            'label' => 'Description',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'user' => [
            'label' => 'User',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'timestamp' => [
            'label' => 'Date and Time',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'data' => [
            'label' => 'Data',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'source' => [
            'label' => 'Source',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'toggleColumns' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Toggle Columns',
        ],
        'reorderRecords' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Reorder',
        ],
        'resetFilters' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Reset filters',
        ],
    ],
    'event_types' => [
        'consent_granted' => 'Consent Granted',
        'consent_withdrawn' => 'Consent Revoked',
        'data_access' => 'Data Access',
        'data_modified' => 'Data Modified',
        'data_deleted' => 'Data Deleted',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'actions' => [
        'create' => [
            'label' => 'Create event',
        ],
        'edit' => [
            'label' => 'Edit event',
        ],
        'delete' => [
            'label' => 'Delete event',
        ],
        'applyFilters' => [
            'label' => 'Apply filters',
        ],
        'resetFilters' => [
            'label' => 'Reset filters',
        ],
        'openFilters' => [
            'label' => 'Filters',
        ],
        'applyTableColumnManager' => [
            'label' => 'Apply columns',
        ],
        'openColumnManager' => [
            'label' => 'Choose columns',
        ],
        'resetColumnManager' => [
            'label' => 'Reset columns',
        ],
        'reorderRecords' => [
            'label' => 'Reorder',
        ],
        'profile' => [
            'label' => 'Profile',
        ],
        'logout' => [
            'label' => 'Log out',
        ],
        'createAnother' => [
            'label' => 'Create & create another',
        ],
        'cancel' => [
            'label' => 'Cancel',
        ],
    ],
];
