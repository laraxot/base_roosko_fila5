<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'Invio SMS',
        'plural' => 'Invio SMS',
    ],
    'navigation' => [
        'name' => 'Invio SMS',
        'plural' => 'Invio SMS',
        'group' => [
            'name' => 'Notifications',
            'description' => 'Manage sending SMS notifications',
        ],
        'label' => 'Invio SMS',
        'icon' => 'heroicon-o-device-phone-mobile',
        'sort' => '15',
    ],
    'fields' => [
        'driver' => [
            'description' => 'Driver SMS',
            'helper_text' => 'Select the provider used to send SMS',
            'placeholder' => 'Seleziona un driver',
            'label' => 'Driver',
            'tooltip' => '',
        ],
        'message' => [
            'description' => 'Message content',
            'helper_text' => 'Message text to send',
            'placeholder' => 'Write the message',
            'label' => 'Message',
            'tooltip' => '',
        ],
        'phone' => [
            'description' => 'Phone number',
            'helper_text' => 'Recipient number',
            'placeholder' => 'Enter the number',
            'label' => 'Numero telefono',
            'tooltip' => '',
        ],
        'gateway' => [
            'description' => 'Gateway SMS',
            'helper_text' => 'Gateway used for sending',
            'placeholder' => 'Gateway SMS',
            'label' => 'Gateway',
            'tooltip' => '',
        ],
        'to' => [
            'tooltip' => '',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
            'label' => 'To',
        ],
        'template_slug' => [
            'tooltip' => '',
            'description' => '',
            'helper_text' => 'Uses the MailTemplate sms_template; otherwise type the text below.',
            'placeholder' => '',
            'label' => 'Template (optional)',
        ],
        'recipient' => [
            'label' => 'Recipient',
            'helper_text' => 'International format, e.g. +393401234567.',
        ],
        'from' => [
            'label' => 'Sender',
            'helper_text' => 'Max 11 characters. Empty = template or config/sms.php sender.',
        ],
        'body' => [
            'label' => 'Text',
            'helper_text' => '',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Send SMS',
            'tooltip' => 'Send an SMS message to the recipient',
            'success_message' => 'SMS sent successfully',
            'error_message' => 'Error sending the SMS',
            'icon' => 'send',
        ],
        'test' => [
            'label' => 'Test connessione',
            'tooltip' => 'Check the connection with the provider',
            'success_message' => 'Connection verified successfully',
            'error_message' => 'Error verifying the connection',
        ],
        'save' => [
            'label' => 'Save',
            'icon' => 'save',
            'tooltip' => 'Save',
        ],
        'profile' => [
            'label' => 'Profile',
        ],
        'logout' => [
            'label' => 'Log out',
        ],
    ],
    'messages' => [
        'success' => 'SMS sent successfully',
        'error' => 'An error occurred while sending the SMS',
        'confirmation' => 'Are you sure you want to send this SMS?',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'sections' => [
        'page' => [
            'title' => 'SMS Sending Test',
            'description' => 'Use this form to test sending SMS messages through different providers.',
        ],
    ],
    'diagnostics' => [
        'title' => 'SMS configuration',
        'default_driver' => 'Default driver: :driver',
        'queue' => 'Queue: :queue',
        'default_driver_missing' => 'WARNING: default driver ":driver" is not in SmsDriverEnum.',
        'pending_jobs' => 'WARNING: :count notifications stuck in the queue (no queue worker running?). This page sends without the queue.',
    ],
    'notifications' => [
        'sent' => [
            'title' => 'SMS accepted by the provider',
            'body' => 'Recipient: :recipient · driver: :driver · response: :response',
        ],
        'error' => [
            'title' => 'SMS sending failed',
        ],
    ],
];
