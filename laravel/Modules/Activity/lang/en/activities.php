<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'History',
    'title' => 'History :record',
    'default_datetime_format' => 'Y-m-d, H:i:s',
    'table' => [
        'field' => 'Field',
        'old' => 'Old',
        'new' => 'New',
        'restore' => 'Restore',
    ],
    'events' => [
        'updated' => 'Updated',
        'created' => 'Created',
        'deleted' => 'Deleted',
        'restored' => 'Restored',
        'restore_successful' => 'Restored successfully',
        'restore_failed' => 'Restore failed',
    ],
    'modified' => 'Modified',
    'fields_modified' => ':count field modified|:count fields modified',
    'anonymous' => 'Anonymous User',
    'navigation' => [
        'label' => 'Missing Navigation Label',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'subject' => [
        'type' => 'Type',
        'id' => 'ID',
        'unknown' => 'Unknown',
    ],
    'metadata' => [
        'log_name' => 'Log',
        'batch_uuid' => 'Batch UUID',
        'properties' => 'Properties',
    ],
    'no_changes' => 'No changes recorded',
    'no_description' => 'No description available',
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
        'log_name' => [
            'label' => 'Log name',
        ],
        'description' => [
            'label' => 'Description',
        ],
        'event' => [
            'label' => 'Event',
        ],
        'subject_type' => [
            'label' => 'Subject type',
        ],
        'subject_id' => [
            'label' => 'Subject id',
        ],
        'causer_type' => [
            'label' => 'Causer type',
        ],
        'causer_id' => [
            'label' => 'Causer id',
        ],
        'batch_uuid' => [
            'label' => 'Batch uuid',
        ],
        'properties' => [
            'label' => 'Properties',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Create activities',
        ],
        'edit' => [
            'label' => 'Edit activities',
        ],
        'delete' => [
            'label' => 'Delete activities',
            'tooltip' => 'Delete',
        ],
        'view' => [
            'label' => 'View',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
    ],
];
