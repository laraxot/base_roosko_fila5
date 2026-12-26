<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Modules\Notify\Enums\MailerEnum;
use Modules\Notify\Filament\Clusters\Test\Concerns\RedirectsToCanonicalPage;

/**
 * Unificata in SendEmail (mailer `custom-smtp`: SMTP digitato nel form): il vecchio URL resta valido e reindirizza.
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class TestSmtpPage extends SendEmail
{
    use RedirectsToCanonicalPage;

    public static function canonicalUrl(): string
    {
        return SendEmail::getUrl(['mailer' => MailerEnum::CUSTOM_SMTP->value]);
    }
}
