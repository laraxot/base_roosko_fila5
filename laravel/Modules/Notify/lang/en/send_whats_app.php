<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Navigation Label',
        'group' => 'Notify',
        'icon' => 'heroicon-o-chat-bubble-oval-left-ellipsis',
        'sort' => 10,
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'fields' => [
        'phone_number' => [
            'label' => 'Phone number',
            'placeholder' => 'Enter the WhatsApp number',
            'helper_text' => 'Phone number for WhatsApp sending',
            'tooltip' => '',
            'description' => '',
        ],
        'message' => [
            'label' => 'Message',
            'placeholder' => 'Enter the WhatsApp message',
            'helper_text' => 'Text of the message to send',
            'tooltip' => '',
            'description' => '',
        ],
        'template' => [
            'label' => 'Template',
            'placeholder' => 'Select template',
            'help' => 'Predefined template for the message',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Send WhatsApp',
            'tooltip' => 'Send WhatsApp message',
            'success' => 'WhatsApp message sent successfully',
            'error' => 'Error while sending the WhatsApp message',
        ],
        'whatsappFormActions' => [
            'icon' => 'whatsappFormActions',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'add' => [
            'icon' => 'add',
        ],
        'delete' => [
            'icon' => 'delete',
        ],
        'reorder' => [
            'icon' => 'reorder',
        ],
        'profile' => [
            'icon' => 'profile',
        ],
        'logout' => [
            'icon' => 'logout',
        ],
    ],
];
