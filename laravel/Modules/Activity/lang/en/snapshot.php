<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Snapshot',
        'plural' => 'Snapshots',
        'group' => [
            'name' => 'Monitoring',
            'description' => 'System snapshot management',
        ],
        'label' => 'Snapshot',
        'sort' => '63',
        'icon' => 'activity-snapshot-animated',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'fields' => [
        'model_type' => [
            'label' => 'Model type',
            'help' => 'Class of the model the snapshot belongs to',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'model_id' => [
            'label' => 'Model ID',
            'help' => 'Identifier of the model record',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'state' => [
            'label' => 'Status',
            'help' => 'Current state of the snapshot',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'created_by_type' => [
            'label' => 'Creator type',
            'help' => 'Class of the entity that created the snapshot',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'created_by_id' => [
            'label' => 'Creator ID',
            'help' => 'Identifier of the entity that created the snapshot',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'id' => [
            'label' => 'ID',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'aggregate_uuid' => [
            'label' => 'Aggregate UUID',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'aggregate_version' => [
            'label' => 'Aggregate version',
            'tooltip' => '',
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
            'label' => 'Updated on',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'aggregate_type' => [
            'label' => 'Aggregate type',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'view' => [
            'label' => 'View',
            'icon' => 'view',
            'tooltip' => 'View the snapshot details',
        ],
        'edit' => [
            'label' => 'Edit',
            'icon' => 'edit',
            'tooltip' => 'Edit this snapshot',
        ],
        'delete' => [
            'label' => 'Delete',
            'icon' => 'delete',
            'tooltip' => 'Delete this snapshot',
        ],
    ],
];
