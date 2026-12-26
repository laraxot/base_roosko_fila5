<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'Invio Telegram',
        'plural' => 'Invio Telegram',
    ],
    'navigation' => [
        'name' => 'Invio Telegram',
        'plural' => 'Invio Telegram',
        'group' => [
            'name' => 'Sistema',
            'description' => 'Send messages through Telegram',
        ],
        'label' => 'Invio Telegram',
        'icon' => 'heroicon-o-paper-airplane',
        'sort' => '50',
    ],
    'fields' => [
        'chat_id' => [
            'label' => 'ID Chat',
            'placeholder' => 'Enter the chat ID',
            'helper_text' => 'Destination Telegram chat ID',
            'description' => 'Unique Telegram chat identifier',
            'tooltip' => '',
        ],
        'message' => [
            'label' => 'Message',
            'placeholder' => 'Enter the message to send',
            'helper_text' => 'Telegram message content',
            'description' => 'Message text to send via Telegram',
            'tooltip' => '',
        ],
        'parse_mode' => [
            'label' => 'Formato',
            'placeholder' => 'Select the format',
            'helper_text' => 'Message parsing format',
            'description' => 'Message formatting mode',
            'options' => [
                'text' => 'Plain text',
                'html' => 'HTML',
                'markdown' => 'Markdown',
            ],
            'tooltip' => '',
        ],
        'text' => [
            'label' => 'Text',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'driver' => [
            'label' => 'Driver',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'disable_web_page_preview' => [
            'label' => 'Disable web page preview',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'disable_notification' => [
            'label' => 'Disable notification',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'reply_to_message_id' => [
            'label' => 'Reply to message id',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'media_url' => [
            'label' => 'Media url',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'media_type' => [
            'label' => 'Media type',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'caption' => [
            'label' => 'Caption',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'recipient' => [
            'label' => 'Recipient',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'body' => [
            'label' => 'Body',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Send Message',
            'tooltip' => 'Send a message via Telegram',
            'success_message' => 'Message sent successfully',
            'error_message' => 'Error sending the message',
            'success' => 'Message sent successfully',
            'error' => 'Error while sending the message',
        ],
        'preview' => [
            'label' => 'Anteprima',
            'tooltip' => 'Show a message preview',
            'success_message' => 'Anteprima generata',
            'error_message' => 'Error generating the preview',
        ],
        'emailFormActions' => [
            'icon' => 'emailFormActions',
            'label' => 'Email Form Actions',
            'tooltip' => '',
        ],
        'save' => [
            'label' => 'Save',
            'icon' => 'save',
            'tooltip' => 'Save',
        ],
        'telegramFormActions' => [
            'icon' => 'telegramFormActions',
            'label' => 'Telegram Form Actions',
            'tooltip' => '',
        ],
        'profile' => [
            'label' => 'Profile',
        ],
        'logout' => [
            'label' => 'Log out',
        ],
    ],
    'messages' => [
        'success' => 'Telegram message sent successfully',
        'error' => 'An error occurred while sending the Telegram message',
        'confirmation' => 'Are you sure you want to send this Telegram message?',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'sections' => [
        'page' => [
            'title' => 'Telegram Sending Test',
            'description' => 'Use this form to test sending Telegram messages through different providers.',
        ],
        'empty' => [
            'label' => 'Empty',
            'heading' => '',
        ],
    ],
];
