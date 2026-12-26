<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Invio Slack',
        'group' => 'Test',
        'icon' => 'heroicon-o-hashtag',
    ],
    'label' => 'Invio Slack',
    'sections' => [
        'page' => [
            'title' => 'Test Invio Slack',
            'description' => 'Messaggio di prova via Incoming Webhook (URL digitato) oppure bot token di services.slack.notifications.',
        ],
    ],
    'fields' => [
        'webhook_url' => [
            'label' => 'Webhook URL',
            'helper_text' => 'Incoming Webhook di Slack. Vuoto = bot token di config.',
        ],
        'channel' => [
            'label' => 'Canale',
            'helper_text' => 'Solo con il bot token, es. #notifiche.',
        ],
        'text' => [
            'label' => 'Testo',
            'helper_text' => '',
        ],
    ],
    'actions' => [
        'showPassword' => [
            'label' => 'showPassword',
        ],
        'hidePassword' => [
            'label' => 'hidePassword',
        ],
    ],
];
