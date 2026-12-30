<?php

declare(strict_types=1);

use Modules\Xot\Logging\SentryBeforeSend;

/*
 * Sentry error monitoring only, privacy strict (ADR docs/adr).
 * DSN only from server .env, never versioned. No PII, no breadcrumbs,
 * no tracing, no query bindings, no request data/headers/cookies.
 * SentryBeforeSend additionally scrubs every event before sending.
 */
return [
    'dsn' => env('SENTRY_LARAVEL_DSN'),
    'release' => env('SENTRY_RELEASE'),
    'environment' => env('SENTRY_ENVIRONMENT', env('APP_ENV')),
    'send_default_pii' => false,
    'traces_sample_rate' => 0.0,
    'profiles_sample_rate' => 0.0,
    'max_breadcrumbs' => 0,
    'attach_stacktrace' => false,
    'spotlight' => false,
    'enable_logs' => false,
    'before_send' => [SentryBeforeSend::class, 'beforeSend'],
    'before_send_transaction' => [SentryBeforeSend::class, 'beforeSendTransaction'],
    'before_send_span' => [SentryBeforeSend::class, 'beforeSendSpan'],
    'before_send_log' => [SentryBeforeSend::class, 'beforeSendLog'],
    'before_send_check_in' => [SentryBeforeSend::class, 'beforeSendCheckIn'],
    'data_collection' => [
        'user_info' => false,
        'cookies' => false,
        'http_headers' => ['request' => [], 'response' => []],
        'http_bodies' => [],
        'query_params' => false,
        'database_query_data' => false,
        'graphql' => false,
        'gen_ai' => false,
    ],
    'breadcrumbs' => [
        'logs' => false,
        'cache' => false,
        'livewire' => false,
        'sql_queries' => false,
        'sql_bindings' => false,
        'queue_info' => false,
        'command_info' => false,
        'http_client_requests' => false,
        'notifications' => false,
    ],
    'tracing' => [
        'queue_jobs' => false,
        'queue_job_transactions' => false,
        'sql_queries' => false,
        'sql_bindings' => false,
        'redis_commands' => false,
        'redis_origin' => false,
        'http_client_requests' => false,
        'missing_routes' => false,
        'views' => false,
        'livewire' => false,
        'default_integrations' => false,
    ],
    'crons' => ['monitor_scheduled_tasks' => false],
];
