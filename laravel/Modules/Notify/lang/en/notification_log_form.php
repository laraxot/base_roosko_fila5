<?php

declare(strict_types=1);

return [
    'fields' => [
        'template_id' => [
            'label' => 'Template',
            'placeholder' => 'Select a template',
            'helper_text' => 'Notification template used for sending, if any',
        ],
        'notifiable_type' => [
            'label' => 'Recipient type',
            'placeholder' => 'Class of the recipient model',
            'helper_text' => 'Eloquent class of the recipient (polymorphic relation)',
        ],
        'notifiable_id' => [
            'label' => 'Recipient ID',
            'placeholder' => 'Recipient ID',
            'helper_text' => 'Identifier of the recipient (polymorphic relation)',
        ],
        'channel' => [
            'label' => 'Channel',
            'placeholder' => 'Select a channel',
            'helper_text' => 'Sending channel (email, SMS, WhatsApp)',
        ],
        'status' => [
            'label' => 'Status',
            'placeholder' => 'Select a status',
            'helper_text' => 'Delivery status of the notification',
        ],
        'status_message' => [
            'label' => 'Status message',
            'placeholder' => 'Error detail or outcome',
            'helper_text' => 'Diagnostic message returned by the sending provider',
        ],
        'data' => [
            'label' => 'Data',
            'helper_text' => 'Extra data (e.g. clicked links)',
        ],
        'metadata' => [
            'label' => 'Metadata',
            'helper_text' => 'Technical metadata of the sending provider',
        ],
        'tenant_id' => [
            'label' => 'Tenant',
            'placeholder' => 'Tenant ID',
            'helper_text' => 'Tenant that owns the log',
        ],
        'sent_at' => [
            'label' => 'Sent on',
        ],
        'delivered_at' => [
            'label' => 'Delivered on',
        ],
        'failed_at' => [
            'label' => 'Failed on',
        ],
        'opened_at' => [
            'label' => 'Opened on',
        ],
        'clicked_at' => [
            'label' => 'Clicked on',
        ],
    ],
];
