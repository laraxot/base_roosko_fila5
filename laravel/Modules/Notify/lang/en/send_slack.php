<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Send Slack',
        'group' => 'Test',
        'icon' => 'heroicon-o-hashtag',
    ],
    'label' => 'Send Slack',
    'sections' => [
        'page' => [
            'title' => 'Slack Send Test',
            'description' => 'Test message via Incoming Webhook (typed URL) or the services.slack.notifications bot token.',
        ],
    ],
    'fields' => [
        'webhook_url' => [
            'label' => 'Webhook URL',
            'helper_text' => 'Slack Incoming Webhook. Empty = bot token from config.',
        ],
        'channel' => [
            'label' => 'Channel',
            'helper_text' => 'Bot token only, e.g. #alerts.',
        ],
        'text' => [
            'label' => 'Text',
            'helper_text' => '',
        ],
    ],
];
