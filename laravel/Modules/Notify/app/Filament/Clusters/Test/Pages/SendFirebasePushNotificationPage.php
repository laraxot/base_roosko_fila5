<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Modules\Notify\Filament\Clusters\Test\Concerns\RedirectsToCanonicalPage;

/**
 * Unificata in SendPushNotification (Firebase Cloud Messaging v1): il vecchio URL resta valido e reindirizza.
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class SendFirebasePushNotificationPage extends SendPushNotification
{
    use RedirectsToCanonicalPage;

    public static function canonicalUrl(): string
    {
        return SendPushNotification::getUrl([]);
    }
}
