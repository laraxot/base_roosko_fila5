<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Scheduler',
        'plural' => 'Scheduler',
        'group' => [
            'name' => 'System',
            'description' => 'Scheduled commands, scheduler and queue',
        ],
        'label' => 'Scheduler',
        'sort' => 71,
        'icon' => 'heroicon-o-clock',
    ],
    'title' => 'Scheduler and queue',
    'heartbeat' => [
        'heading' => 'Is the scheduler running?',
        'alive' => 'Running',
        'dead' => 'Stopped',
        'last' => 'last heartbeat :at.',
        'never' => 'no heartbeat recorded.',
        'fix' => 'Without the scheduler no scheduled command starts (syncs, signals, auto trading). The server needs this crontab line (crontab -e):',
    ],
    'queue' => [
        'heading' => 'Job queue',
        'connection' => 'Queue connection: :connection.',
        'sync' => 'Jobs run immediately, inside whoever starts them: no worker needed.',
        'worker' => 'Jobs wait for a worker: keep this command running (with supervisor or systemd):',
        'pending' => ':count pending jobs',
        'failed' => ':count failed jobs',
    ],
    'events' => [
        'heading' => 'Commands scheduled in code (:count)',
        'description' => 'Those registered by the modules, in the order they will run next. They are changed in code or config, not here.',
        'command' => 'Command',
        'expression' => 'When (cron)',
        'next' => 'Next run',
        'options' => 'Options',
        'without_overlapping' => 'never two at once',
        'one_server' => 'one server only',
    ],
];
