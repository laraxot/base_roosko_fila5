<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Invio Push Notification',
        'group' => 'Notifiche',
        'icon' => 'heroicon-o-bell-alert',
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
        'token' => [
            'label' => 'Token',
        ],
        'title' => [
            'label' => 'Title',
        ],
        'body' => [
            'label' => 'Text',
        ],
        'image_url' => [
            'label' => 'Image URL',
        ],
        'notification_type' => [
            'label' => 'Notification type',
        ],
        'high_priority' => [
            'label' => 'High priority',
        ],
        'custom_data' => [
            'label' => 'Custom data',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Create Firebase push notification',
        ],
        'edit' => [
            'label' => 'Edit Firebase push notification',
        ],
        'delete' => [
            'label' => 'Delete Firebase push notification',
        ],
        'sendPushNotification' => [
            'icon' => 'sendPushNotification',
            'label' => 'Send push notification',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'add' => [
            'label' => 'Add',
        ],
        'reorder' => [
            'label' => 'Reorder',
        ],
        'profile' => [
            'label' => 'Profile',
        ],
        'logout' => [
            'label' => 'Log out',
        ],
    ],
    'title' => 'Push notification test (Firebase)',
];
