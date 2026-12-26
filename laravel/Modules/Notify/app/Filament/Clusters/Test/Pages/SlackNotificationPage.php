<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Modules\Notify\Filament\Clusters\Test\Concerns\RedirectsToCanonicalPage;

/**
 * Unificata in SendSlack (webhook o bot token): il vecchio URL resta valido e reindirizza.
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class SlackNotificationPage extends SendSlack
{
    use RedirectsToCanonicalPage;

    public static function canonicalUrl(): string
    {
        return SendSlack::getUrl([]);
    }
}
