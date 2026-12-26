<?php

declare(strict_types=1);

return [
    'send_notification_bulk' => [
        'label' => 'Send notifications',
        'form' => [
            'template_slug' => [
                'label' => 'Template',
                'placeholder' => 'Select a template',
                'helper_text' => 'Select the notification template to use',
            ],
            'channels' => [
                'label' => 'Channels',
                'helper_text' => 'Select one or more sending channels',
                'options' => [
                    'mail' => 'Email',
                    'sms' => 'SMS',
                    'whatsapp' => 'WhatsApp',
                ],
            ],
        ],
        'errors' => [
            'unsupported_channel' => 'Channel :channel is not supported',
            'email_not_available' => 'Email not available for this record',
            'phone_not_available' => 'Phone number not available for this record',
            'whatsapp_not_available' => 'WhatsApp number not available for this record',
            'channel_not_sent' => 'Channel not sent (data not available)',
        ],
        'notifications' => [
            'success' => [
                'title' => 'Notifications sent',
                'body' => ':count of :total notifications sent successfully',
            ],
            'warning' => [
                'title' => 'Invalid data',
                'invalid_data' => 'Select a template and at least one channel',
            ],
            'error' => [
                'title' => 'Some notifications were not sent',
                'item' => 'Record :record (channel :channel): :error',
                'more_errors' => '... and :count more errors',
            ],
        ],
    ],
    'label' => 'Actions',
    'plural_label' => 'Actions',
    'navigation' => [
        'name' => 'Actions',
        'plural' => 'Actions',
        'group' => [
            'name' => 'General',
            'description' => 'General settings',
        ],
        'label' => 'Actions',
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
