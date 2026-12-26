<?php

declare(strict_types=1);

return [
    'values' => [
        'mail' => [
            'label' => 'Email',
            'color' => 'info',
            'icon' => 'heroicon-o-envelope',
            'description' => 'Sent by email',
        ],
        'sms' => [
            'label' => 'SMS',
            'color' => 'warning',
            'icon' => 'heroicon-o-device-phone-mobile',
            'description' => 'Sent by text message',
        ],
        'whatsapp' => [
            'label' => 'WhatsApp',
            'color' => 'success',
            'icon' => 'heroicon-o-chat-bubble-left-right',
            'description' => 'Sent by WhatsApp message',
        ],
    ],
    'label' => 'Channel enum',
    'plural_label' => 'Channel enums',
    'navigation' => [
        'name' => 'Channel enum',
        'plural' => 'Channel enum',
        'group' => [
            'name' => 'General',
            'description' => 'General settings',
        ],
        'label' => 'Channel enum',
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
    'actions' => [
        'create' => [
            'label' => 'Create channel enum',
        ],
        'edit' => [
            'label' => 'Edit channel enum',
        ],
        'delete' => [
            'label' => 'Delete channel enum',
        ],
    ],
];
