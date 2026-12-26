<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Panel;
use Modules\Notify\Enums\SmsDriverEnum;
use Modules\Notify\Filament\Clusters\Test\Concerns\RedirectsToCanonicalPage;

/**
 * Unificata in SendSms (driver `netfun` preselezionato): il vecchio URL resta valido e reindirizza.
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class SendNetfunSmsPage extends SendSms
{
    use RedirectsToCanonicalPage;

    public static function getSlug(?Panel $panel = null): string
    {
        return 'send-netfun-sms-page';
    }

    public static function canonicalUrl(): string
    {
        return SendSms::getUrl(['driver' => SmsDriverEnum::NETFUN->value]);
    }
}
