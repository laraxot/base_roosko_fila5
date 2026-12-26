<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Panel;
use Modules\Notify\Filament\Clusters\Test\Concerns\RedirectsToCanonicalPage;

/**
 * Unificata in SendSms (driver da SmsDriverEnum): il vecchio URL resta valido e reindirizza.
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class SendSmsPage extends SendSms
{
    use RedirectsToCanonicalPage;

    public static function getSlug(?Panel $panel = null): string
    {
        return 'send-sms-page';
    }

    public static function canonicalUrl(): string
    {
        return SendSms::getUrl([]);
    }
}
