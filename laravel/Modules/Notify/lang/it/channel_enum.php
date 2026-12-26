<?php

declare(strict_types=1);

return [
    'values' => [
        'mail' => [
            'label' => 'Mail',
            'color' => 'info',
            'icon' => 'heroicon-o-envelope',
            'description' => 'Invio per posta elettronica',
        ],
        'sms' => [
            'label' => 'SMS',
            'color' => 'warning',
            'icon' => 'heroicon-o-device-phone-mobile',
            'description' => 'Invio per messaggio breve',
        ],
        'whatsapp' => [
            'label' => 'WhatsApp',
            'color' => 'success',
            'icon' => 'heroicon-o-chat-bubble-left-right',
            'description' => 'Invio per messaggio WhatsApp',
        ],
    ],
    'label' => 'Channel Enum',
    'plural_label' => 'Channel Enum (Plurale)',
    'navigation' => [
        'name' => 'Channel Enum',
        'plural' => 'Channel Enum',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Channel Enum',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data Creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima Modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea Channel Enum',
        ],
        'edit' => [
            'label' => 'Modifica Channel Enum',
        ],
        'delete' => [
            'label' => 'Elimina Channel Enum',
        ],
    ],
];
